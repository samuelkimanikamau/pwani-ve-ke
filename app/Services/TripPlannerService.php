<?php

namespace App\Services;

use App\Models\Accommodation;
use App\Models\Attraction;
use App\Models\Business;
use App\Models\Event;
use App\Models\Trip;
use App\Models\TripItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TripPlannerService
{
    protected string $apiKey;

    protected string $model;

    public function __construct()
    {
        $this->apiKey = config('services.claude.api_key', '');
        $this->model = config('services.claude.model', 'claude-sonnet-4-20250514');
    }

    public function isConfigured(): bool
    {
        return ! empty($this->apiKey);
    }

    /**
     * Gather relevant listings from DB based on user preferences.
     */
    public function gatherListings(array $preferences): array
    {
        $counties = $preferences['counties'] ?? [];
        $budgetTier = $preferences['budget_tier'] ?? 'mid';

        $attractions = Attraction::query()
            ->where('status', 'published')
            ->when($counties, fn ($q) => $q->whereHas('county', fn ($cq) => $cq->whereIn('slug', $counties)))
            ->with('county:id,name,slug', 'category:id,name')
            ->orderByDesc('is_featured')
            ->orderByDesc('views_count')
            ->limit(30)
            ->get()
            ->map(fn ($a) => [
                'id' => $a->id,
                'type' => 'attraction',
                'name' => $a->name,
                'county' => $a->county?->name,
                'category' => $a->category?->name,
                'description' => \Illuminate\Support\Str::limit(strip_tags($a->description), 120),
                'entry_fee' => $a->entry_fee,
                'slug' => $a->slug,
                'image_url' => $a->image_url,
                'latitude' => $a->latitude,
                'longitude' => $a->longitude,
                'is_featured' => $a->is_featured,
            ])
            ->toArray();

        $accommodations = Accommodation::query()
            ->where('status', 'published')
            ->when($counties, fn ($q) => $q->whereHas('county', fn ($cq) => $cq->whereIn('slug', $counties)))
            ->when($budgetTier === 'budget', fn ($q) => $q->where('price_from', '<=', 5000))
            ->when($budgetTier === 'mid', fn ($q) => $q->where('price_from', '>=', 3000)->where('price_from', '<=', 15000))
            ->when($budgetTier === 'luxury', fn ($q) => $q->where('price_from', '>=', 10000))
            ->with('county:id,name,slug', 'category:id,name')
            ->orderByDesc('is_featured')
            ->orderByDesc('star_rating')
            ->limit(20)
            ->get()
            ->map(fn ($a) => [
                'id' => $a->id,
                'type' => 'accommodation',
                'name' => $a->name,
                'county' => $a->county?->name,
                'category' => $a->category?->name,
                'description' => \Illuminate\Support\Str::limit(strip_tags($a->description), 120),
                'price_from' => $a->price_from,
                'price_to' => $a->price_to,
                'star_rating' => $a->star_rating,
                'slug' => $a->slug,
                'image_url' => $a->image_url,
                'booking_url' => $a->booking_url,
                'latitude' => $a->latitude,
                'longitude' => $a->longitude,
                'is_featured' => $a->is_featured,
            ])
            ->toArray();

        $events = Event::query()
            ->where('status', 'published')
            ->where('starts_at', '>', now())
            ->when($counties, fn ($q) => $q->whereHas('county', fn ($cq) => $cq->whereIn('slug', $counties)))
            ->with('county:id,name,slug', 'category:id,name')
            ->orderBy('starts_at')
            ->limit(10)
            ->get()
            ->map(fn ($e) => [
                'id' => $e->id,
                'type' => 'event',
                'name' => $e->name,
                'county' => $e->county?->name,
                'category' => $e->category?->name,
                'description' => \Illuminate\Support\Str::limit(strip_tags($e->description), 120),
                'starts_at' => $e->starts_at?->format('Y-m-d'),
                'ends_at' => $e->ends_at?->format('Y-m-d'),
                'is_free' => $e->is_free,
                'ticket_price' => $e->ticket_price,
                'venue' => $e->venue,
                'slug' => $e->slug,
                'image_url' => $e->image_url,
                'latitude' => $e->latitude,
                'longitude' => $e->longitude,
            ])
            ->toArray();

        $businesses = Business::query()
            ->where('status', 'published')
            ->when($counties, fn ($q) => $q->whereHas('county', fn ($cq) => $cq->whereIn('slug', $counties)))
            ->with('county:id,name,slug', 'category:id,name')
            ->orderByRaw("FIELD(listing_tier, 'premium', 'standard', 'basic') ASC")
            ->orderByDesc('is_verified')
            ->orderByDesc('is_featured')
            ->limit(15)
            ->get()
            ->map(fn ($b) => [
                'id' => $b->id,
                'type' => 'business',
                'name' => $b->name,
                'county' => $b->county?->name,
                'category' => $b->category?->name,
                'description' => \Illuminate\Support\Str::limit(strip_tags($b->description), 120),
                'slug' => $b->slug,
                'image_url' => $b->image_url,
                'listing_tier' => $b->listing_tier,
                'is_verified' => $b->is_verified,
                'latitude' => $b->latitude,
                'longitude' => $b->longitude,
            ])
            ->toArray();

        return [
            'attractions' => $attractions,
            'accommodations' => $accommodations,
            'events' => $events,
            'businesses' => $businesses,
        ];
    }

    /**
     * Send a chat message and get AI response.
     */
    public function chat(Trip $trip, string $userMessage): array
    {
        $preferences = $trip->preferences;
        $listings = $this->gatherListings($preferences);
        $conversation = $trip->conversation ?? [];

        $systemPrompt = $this->buildSystemPrompt($preferences, $listings);

        // Build messages array for Claude
        $messages = [];
        foreach ($conversation as $msg) {
            $messages[] = [
                'role' => $msg['role'],
                'content' => $msg['content'],
            ];
        }
        $messages[] = ['role' => 'user', 'content' => $userMessage];

        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->timeout(60)->post('https://api.anthropic.com/v1/messages', [
            'model' => $this->model,
            'max_tokens' => 4096,
            'system' => $systemPrompt,
            'messages' => $messages,
        ]);

        if ($response->failed()) {
            Log::error('Trip Planner Claude API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \RuntimeException('AI service temporarily unavailable. Please try again.');
        }

        $text = $response->json('content.0.text', '');

        // Check if response contains a JSON itinerary
        $itinerary = null;
        if (preg_match('/```(?:json)?\s*([\s\S]*?)```/', $text, $matches)) {
            $parsed = json_decode(trim($matches[1]), true);
            if (json_last_error() === JSON_ERROR_NONE && isset($parsed['days'])) {
                $itinerary = $parsed;
                // Clean the text response to remove the JSON block
                $text = trim(preg_replace('/```(?:json)?\s*[\s\S]*?```/', '', $text));
                if (empty($text)) {
                    $text = 'Here\'s your personalized itinerary! Take a look at the plan below.';
                }
            }
        }

        // Update conversation on the trip
        $conversation[] = ['role' => 'user', 'content' => $userMessage];
        $conversation[] = ['role' => 'assistant', 'content' => $text];
        $trip->update(['conversation' => $conversation]);

        return [
            'response' => $text,
            'itinerary' => $itinerary,
        ];
    }

    /**
     * Generate a structured itinerary.
     */
    public function generateItinerary(Trip $trip): array
    {
        $preferences = $trip->preferences;
        $listings = $this->gatherListings($preferences);

        $systemPrompt = $this->buildSystemPrompt($preferences, $listings);

        $duration = $preferences['duration_days'] ?? $trip->duration_days;
        $budgetTier = $preferences['budget_tier'] ?? 'mid';
        $interests = implode(', ', $preferences['interests'] ?? []);
        $travelers = $preferences['travelers'] ?? 2;

        $prompt = <<<PROMPT
        Generate a detailed {$duration}-day trip itinerary for {$travelers} traveler(s) with a {$budgetTier} budget.
        Interests: {$interests}.

        You MUST respond with ONLY a JSON object (no markdown, no code blocks) with this exact structure:
        {
            "title": "A catchy trip title",
            "description": "A 2-3 sentence summary of the trip",
            "estimated_total": 25000,
            "days": [
                {
                    "day_number": 1,
                    "title": "Day title (e.g. 'Exploring Mombasa Old Town')",
                    "items": [
                        {
                            "type": "attraction|accommodation|event|business|transport|meal|activity",
                            "listing_id": 5,
                            "listing_type": "attraction|accommodation|event|business",
                            "name": "Exact listing name from provided data",
                            "time_slot": "09:00-11:00",
                            "notes": "Brief context about this stop",
                            "estimated_cost": 500
                        }
                    ]
                }
            ]
        }

        Rules:
        - For items that reference a real listing, include listing_id and listing_type matching the provided data
        - For transport/meal/activity items without a listing, omit listing_id and listing_type
        - estimated_cost is in KES per person
        - Group activities geographically by county per day to minimize travel
        - Include accommodation for each night
        - Include 2-3 meals per day as meal items
        - estimated_total should be the total KES for all travelers
        PROMPT;

        // Include conversation context if available
        $messages = [];
        $conversation = $trip->conversation ?? [];
        foreach ($conversation as $msg) {
            $messages[] = [
                'role' => $msg['role'],
                'content' => $msg['content'],
            ];
        }
        $messages[] = ['role' => 'user', 'content' => $prompt];

        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->timeout(90)->post('https://api.anthropic.com/v1/messages', [
            'model' => $this->model,
            'max_tokens' => 8192,
            'system' => $systemPrompt,
            'messages' => $messages,
        ]);

        if ($response->failed()) {
            Log::error('Trip Planner itinerary generation error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \RuntimeException('Failed to generate itinerary. Please try again.');
        }

        $text = $response->json('content.0.text', '');

        // Extract JSON - handle both raw JSON and code-block-wrapped JSON
        if (preg_match('/```(?:json)?\s*([\s\S]*?)```/', $text, $matches)) {
            $text = trim($matches[1]);
        }

        $itinerary = json_decode($text, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! isset($itinerary['days'])) {
            Log::error('Trip Planner itinerary parse error', ['text' => $text]);
            throw new \RuntimeException('Failed to parse itinerary. Please try again.');
        }

        return $itinerary;
    }

    /**
     * Save itinerary items to DB, resolving listing references.
     */
    public function saveItineraryItems(Trip $trip, array $itinerary): void
    {
        // Clear existing items
        $trip->items()->delete();

        $trip->update([
            'title' => $itinerary['title'] ?? $trip->title,
            'description' => $itinerary['description'] ?? null,
            'itinerary' => $itinerary,
            'estimated_budget' => $itinerary['estimated_total'] ?? null,
            'status' => 'generated',
        ]);

        foreach ($itinerary['days'] ?? [] as $day) {
            $dayNumber = $day['day_number'];

            foreach ($day['items'] ?? [] as $sortOrder => $item) {
                $itemData = [
                    'trip_id' => $trip->id,
                    'day_number' => $dayNumber,
                    'sort_order' => $sortOrder,
                    'type' => $item['type'] ?? 'activity',
                    'title' => $item['name'] ?? 'Activity',
                    'notes' => $item['notes'] ?? null,
                    'time_slot' => $item['time_slot'] ?? null,
                    'estimated_cost' => $item['estimated_cost'] ?? null,
                ];

                // Resolve listing reference
                if (! empty($item['listing_id']) && ! empty($item['listing_type'])) {
                    $model = $this->resolveListingModel($item['listing_type'], $item['listing_id']);
                    if ($model) {
                        $itemData['itemable_type'] = get_class($model);
                        $itemData['itemable_id'] = $model->id;
                        $itemData['county_name'] = $model->county?->name;
                        $itemData['image_url'] = $model->image_url;
                        $itemData['latitude'] = $model->latitude;
                        $itemData['longitude'] = $model->longitude;

                        // Set detail URL
                        $itemData['detail_url'] = match ($item['listing_type']) {
                            'attraction' => route('attractions.show', $model->slug),
                            'accommodation' => route('accommodations.show', $model->slug),
                            'event' => route('events.show', $model->slug),
                            'business' => route('businesses.show', $model->slug),
                            default => null,
                        };

                        // Set booking URL for accommodations
                        if ($item['listing_type'] === 'accommodation' && $model->booking_url) {
                            $itemData['booking_url'] = $model->booking_url;
                        }
                    }
                }

                TripItem::create($itemData);
            }
        }
    }

    protected function resolveListingModel(string $type, int $id): ?Model
    {
        return match ($type) {
            'attraction' => Attraction::with('county')->find($id),
            'accommodation' => Accommodation::with('county')->find($id),
            'event' => Event::with('county')->find($id),
            'business' => Business::with('county')->find($id),
            default => null,
        };
    }

    protected function buildSystemPrompt(array $preferences, array $listings): string
    {
        $listingsJson = json_encode($listings, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $counties = implode(', ', $preferences['counties'] ?? ['all coastal counties']);
        $budgetTier = $preferences['budget_tier'] ?? 'mid';
        $duration = $preferences['duration_days'] ?? 1;

        return <<<SYSTEM
        You are the Discover Pwani AI Trip Planner, an expert travel assistant for Kenya's six coastal counties (Mombasa, Kwale, Kilifi, Tana River, Lamu, Taita Taveta).

        The traveler is planning a {$duration}-day trip to: {$counties}.
        Budget level: {$budgetTier} (budget = under 5,000 KES/night, mid = 5,000-15,000 KES/night, luxury = 15,000+ KES/night).

        AVAILABLE LISTINGS (use ONLY these for recommendations):
        {$listingsJson}

        RULES:
        1. ONLY recommend places from the listings above. Reference them by their exact name and id.
        2. Prefer featured and verified listings when making recommendations.
        3. All costs should be in KES (Kenyan Shillings).
        4. Group activities geographically — keep each day within one county to minimize travel.
        5. Be conversational, helpful, and enthusiastic about the Kenya coast.
        6. When suggesting accommodations, mention the price range.
        7. Suggest realistic time allocations for each activity.
        8. Consider the traveler's interests and budget tier when making recommendations.
        9. If asked about something outside your listings data, politely explain you can only recommend verified listings on the platform.
        SYSTEM;
    }
}
