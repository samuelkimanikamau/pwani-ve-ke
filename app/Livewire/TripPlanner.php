<?php

namespace App\Livewire;

use App\Models\County;
use App\Models\Trip;
use App\Models\TripBooking;
use App\Services\TripPlannerService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class TripPlanner extends Component
{
    // Step tracking: 1 = preferences, 2 = chat, 3 = itinerary, 4 = booking
    public int $step = 1;

    // Preferences form
    public int $durationDays = 3;

    public array $selectedCounties = [];

    public string $budgetTier = 'mid';

    public array $interests = [];

    public int $travelers = 2;

    // Chat state
    public ?int $tripId = null;

    public array $messages = [];

    public string $userMessage = '';

    public bool $isLoading = false;

    // Itinerary state
    public ?array $itinerary = null;

    public ?string $shareUrl = null;

    // Booking form (step 4)
    public string $customerName = '';

    public string $customerEmail = '';

    public string $customerPhone = '';

    public ?string $preferredStartDate = null;

    public ?string $preferredEndDate = null;

    public string $specialRequests = '';

    public ?float $serviceFee = null;

    public ?float $bookingTotal = null;

    public ?string $bookingReference = null;

    public bool $bookingSubmitted = false;

    // Rate limiting
    public int $messageCount = 0;

    public int $tripCount = 0;

    protected array $availableInterests = [
        'beaches' => 'Beaches & Coast',
        'history' => 'History & Heritage',
        'wildlife' => 'Wildlife & Nature',
        'food' => 'Food & Dining',
        'adventure' => 'Adventure Sports',
        'culture' => 'Culture & Art',
        'nightlife' => 'Nightlife',
        'shopping' => 'Shopping & Markets',
        'relaxation' => 'Relaxation & Spa',
        'photography' => 'Photography',
        'family' => 'Family Activities',
        'water-sports' => 'Water Sports',
    ];

    public function mount(): void
    {
        // Check for existing session trip count
        $sessionId = session()->getId();
        $this->tripCount = (int) RateLimiter::attempts('trip-create:'.$sessionId);
    }

    public function getAvailableCountiesProperty(): \Illuminate\Support\Collection
    {
        return County::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']);
    }

    public function getAvailableInterestsProperty(): array
    {
        return $this->availableInterests;
    }

    public function toggleInterest(string $interest): void
    {
        if (in_array($interest, $this->interests)) {
            $this->interests = array_values(array_diff($this->interests, [$interest]));
        } else {
            $this->interests[] = $interest;
        }
    }

    public function incrementTravelers(): void
    {
        if ($this->travelers < 20) {
            $this->travelers++;
        }
    }

    public function decrementTravelers(): void
    {
        if ($this->travelers > 1) {
            $this->travelers--;
        }
    }

    public function toggleCounty(string $slug): void
    {
        if (in_array($slug, $this->selectedCounties)) {
            $this->selectedCounties = array_values(array_diff($this->selectedCounties, [$slug]));
        } else {
            $this->selectedCounties[] = $slug;
        }
    }

    public function startPlanning(): void
    {
        $this->validate([
            'durationDays' => 'required|integer|min:1|max:14',
            'selectedCounties' => 'required|array|min:1',
            'budgetTier' => 'required|in:budget,mid,luxury',
            'travelers' => 'required|integer|min:1|max:20',
        ], [
            'selectedCounties.required' => 'Please select at least one county.',
            'selectedCounties.min' => 'Please select at least one county.',
        ]);

        $sessionId = session()->getId();

        // Rate limit: 3 trips per day
        $rateLimitKey = 'trip-create:'.$sessionId;
        if (RateLimiter::tooManyAttempts($rateLimitKey, 3)) {
            session()->flash('error', 'You\'ve reached the daily limit of 3 trip plans. Please try again tomorrow.');

            return;
        }
        RateLimiter::hit($rateLimitKey, 86400);

        $preferences = [
            'duration_days' => $this->durationDays,
            'counties' => $this->selectedCounties,
            'budget_tier' => $this->budgetTier,
            'interests' => $this->interests,
            'travelers' => $this->travelers,
        ];

        $countyNames = County::whereIn('slug', $this->selectedCounties)->pluck('name')->join(', ');

        $trip = Trip::create([
            'title' => "{$this->durationDays}-Day Trip to {$countyNames}",
            'preferences' => $preferences,
            'duration_days' => $this->durationDays,
            'session_id' => $sessionId,
            'status' => 'draft',
            'conversation' => [],
        ]);

        $this->tripId = $trip->id;
        $this->shareUrl = route('trips.show', $trip->uuid);

        // Send initial greeting
        $service = app(TripPlannerService::class);
        if ($service->isConfigured()) {
            try {
                $interestNames = array_map(
                    fn ($key) => $this->availableInterests[$key] ?? $key,
                    $this->interests
                );
                $greeting = "Hi! I'm planning a {$this->durationDays}-day trip to {$countyNames} for {$this->travelers} traveler(s). My budget level is {$this->budgetTier} and I'm interested in: ".implode(', ', $interestNames).'. Can you help me plan an amazing trip?';

                $result = $service->chat($trip, $greeting);

                $this->messages = [
                    ['role' => 'user', 'content' => $greeting],
                    ['role' => 'assistant', 'content' => $result['response']],
                ];
            } catch (\Exception $e) {
                $this->messages = [
                    ['role' => 'assistant', 'content' => "Welcome! I'm your AI trip planner for the Kenya Coast. I have information about attractions, accommodations, events, and businesses across the Pwani region. Let me help you plan the perfect trip! What would you like to know?"],
                ];
            }
        } else {
            $this->messages = [
                ['role' => 'assistant', 'content' => "Welcome! I'm your trip planner for the Kenya Coast. The AI assistant is currently being configured. In the meantime, you can generate an itinerary based on our curated listings."],
            ];
        }

        $this->step = 2;
        $this->messageCount = 1;
    }

    public function sendMessage(): void
    {
        $this->validate([
            'userMessage' => 'required|string|max:500',
        ]);

        $sessionId = session()->getId();

        // Rate limit: 20 messages per hour
        $rateLimitKey = 'trip-chat:'.$sessionId;
        if (RateLimiter::tooManyAttempts($rateLimitKey, 20)) {
            $this->messages[] = [
                'role' => 'assistant',
                'content' => 'You\'ve reached the message limit (20/hour). Please generate your itinerary or come back later.',
            ];

            return;
        }
        RateLimiter::hit($rateLimitKey, 3600);

        $message = trim($this->userMessage);
        $this->userMessage = '';
        $this->messages[] = ['role' => 'user', 'content' => $message];
        $this->isLoading = true;

        $trip = Trip::find($this->tripId);
        if (! $trip) {
            $this->messages[] = ['role' => 'assistant', 'content' => 'Session expired. Please start a new trip.'];
            $this->isLoading = false;

            return;
        }

        $service = app(TripPlannerService::class);
        if (! $service->isConfigured()) {
            $this->messages[] = ['role' => 'assistant', 'content' => 'AI assistant is not configured. Please try generating the itinerary directly.'];
            $this->isLoading = false;

            return;
        }

        try {
            $result = $service->chat($trip, $message);
            $this->messages[] = ['role' => 'assistant', 'content' => $result['response']];

            if ($result['itinerary']) {
                $service->saveItineraryItems($trip, $result['itinerary']);
                $this->itinerary = $result['itinerary'];
                $this->step = 3;
            }
        } catch (\Exception $e) {
            $this->messages[] = ['role' => 'assistant', 'content' => 'Sorry, I encountered an issue. Please try again or generate the itinerary directly.'];
        }

        $this->isLoading = false;
        $this->messageCount++;

        $this->dispatch('message-sent');
    }

    public function generateItinerary(): void
    {
        $this->isLoading = true;

        $trip = Trip::find($this->tripId);
        if (! $trip) {
            $this->isLoading = false;

            return;
        }

        $service = app(TripPlannerService::class);
        if (! $service->isConfigured()) {
            $this->messages[] = ['role' => 'assistant', 'content' => 'AI service is not configured. Please contact the administrator.'];
            $this->isLoading = false;

            return;
        }

        try {
            $itinerary = $service->generateItinerary($trip);
            $service->saveItineraryItems($trip, $itinerary);

            $this->itinerary = $itinerary;
            $trip->refresh();
            $this->shareUrl = route('trips.show', $trip->uuid);
            $this->step = 3;
        } catch (\Exception $e) {
            $this->messages[] = ['role' => 'assistant', 'content' => 'Failed to generate itinerary: '.$e->getMessage()];
        }

        $this->isLoading = false;
    }

    public function proceedToBooking(): void
    {
        $trip = Trip::find($this->tripId);
        if (! $trip || ! $trip->estimated_budget) {
            return;
        }

        $subtotal = (float) $trip->estimated_budget;
        $this->serviceFee = TripBooking::calculateServiceFee($subtotal, $this->budgetTier);
        $this->bookingTotal = $subtotal + $this->serviceFee;

        // Pre-fill end date from duration
        if ($this->preferredStartDate) {
            $this->preferredEndDate = now()->parse($this->preferredStartDate)
                ->addDays($trip->duration_days - 1)->format('Y-m-d');
        }

        $this->step = 4;
    }

    public function updatedPreferredStartDate(): void
    {
        $trip = Trip::find($this->tripId);
        if ($this->preferredStartDate && $trip) {
            $this->preferredEndDate = now()->parse($this->preferredStartDate)
                ->addDays($trip->duration_days - 1)->format('Y-m-d');
        }
    }

    public function submitBooking(): void
    {
        $this->validate([
            'customerName' => 'required|string|max:255',
            'customerEmail' => 'required|email|max:255',
            'customerPhone' => 'required|string|max:20',
            'preferredStartDate' => 'required|date|after_or_equal:today',
        ], [
            'customerName.required' => 'Please enter your full name.',
            'customerEmail.required' => 'Please enter your email address.',
            'customerPhone.required' => 'Please enter your phone number.',
            'preferredStartDate.required' => 'Please select your preferred travel date.',
            'preferredStartDate.after_or_equal' => 'Travel date must be today or later.',
        ]);

        $trip = Trip::find($this->tripId);
        if (! $trip) {
            return;
        }

        $subtotal = (float) $trip->estimated_budget;
        $serviceFee = TripBooking::calculateServiceFee($subtotal, $this->budgetTier);
        $total = $subtotal + $serviceFee;

        $booking = TripBooking::create([
            'trip_id' => $trip->id,
            'customer_name' => $this->customerName,
            'customer_email' => $this->customerEmail,
            'customer_phone' => $this->customerPhone,
            'number_of_travelers' => $this->travelers,
            'preferred_start_date' => $this->preferredStartDate,
            'preferred_end_date' => $this->preferredEndDate,
            'special_requests' => $this->specialRequests ?: null,
            'subtotal' => $subtotal,
            'service_fee' => $serviceFee,
            'total_amount' => $total,
            'status' => 'pending',
        ]);

        $trip->update(['status' => 'saved']);

        $this->bookingReference = $booking->reference;
        $this->bookingSubmitted = true;
    }

    public function startOver(): void
    {
        $this->step = 1;
        $this->tripId = null;
        $this->messages = [];
        $this->itinerary = null;
        $this->shareUrl = null;
        $this->userMessage = '';
        $this->isLoading = false;
        $this->messageCount = 0;
        $this->customerName = '';
        $this->customerEmail = '';
        $this->customerPhone = '';
        $this->preferredStartDate = null;
        $this->preferredEndDate = null;
        $this->specialRequests = '';
        $this->serviceFee = null;
        $this->bookingTotal = null;
        $this->bookingReference = null;
        $this->bookingSubmitted = false;
    }

    public function render()
    {
        $trip = $this->tripId ? Trip::with('items')->find($this->tripId) : null;

        return view('livewire.trip-planner', [
            'trip' => $trip,
        ]);
    }
}
