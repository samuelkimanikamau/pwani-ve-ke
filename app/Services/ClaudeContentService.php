<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ClaudeContentService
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

    public function generate(string $resourceType, array $context): array
    {
        $prompt = $this->buildPrompt($resourceType, $context);

        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->timeout(30)->post('https://api.anthropic.com/v1/messages', [
            'model' => $this->model,
            'max_tokens' => 2048,
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        if ($response->failed()) {
            Log::error('Claude API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new \RuntimeException('Claude API request failed: '.$response->status());
        }

        $text = $response->json('content.0.text', '');

        // Extract JSON from the response (handle markdown code blocks)
        if (preg_match('/```(?:json)?\s*([\s\S]*?)```/', $text, $matches)) {
            $text = trim($matches[1]);
        }

        $data = json_decode($text, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('Claude API response parse error', ['text' => $text]);
            throw new \RuntimeException('Failed to parse AI response as JSON.');
        }

        return $data;
    }

    protected function buildPrompt(string $resourceType, array $context): string
    {
        $name = $context['name'] ?? 'Unknown';
        $county = $context['county'] ?? '';
        $category = $context['category'] ?? '';
        $type = $context['type'] ?? '';

        $location = $county ? "in {$county} County, Kenya Coast" : 'on the Kenya Coast';
        $categoryHint = $category ? " (category: {$category})" : '';
        $typeHint = $type ? " (type: {$type})" : '';

        $systemInstruction = "You are a content writer for Discover Pwani, a platform showcasing Kenya's six coastal counties (Mombasa, Kwale, Kilifi, Tana River, Lamu, Taita Taveta). Generate realistic, informative content that reflects the actual culture, geography, and character of the Kenya coast. Use plausible Kenyan phone numbers (e.g. +254 XXX XXX XXX), real-sounding addresses, and locally appropriate details. Respond with ONLY valid JSON, no markdown formatting.";

        return match ($resourceType) {
            'attraction' => $this->attractionPrompt($name, $location, $categoryHint, $systemInstruction),
            'accommodation' => $this->accommodationPrompt($name, $location, $categoryHint, $systemInstruction),
            'business' => $this->businessPrompt($name, $location, $categoryHint, $systemInstruction),
            'event' => $this->eventPrompt($name, $location, $categoryHint, $systemInstruction),
            'article' => $this->articlePrompt($name, $location, $categoryHint, $typeHint, $systemInstruction),
            'institution' => $this->institutionPrompt($name, $location, $categoryHint, $typeHint, $systemInstruction),
            'service' => $this->servicePrompt($name, $location, $categoryHint, $typeHint, $systemInstruction),
            default => throw new \InvalidArgumentException("Unknown resource type: {$resourceType}"),
        };
    }

    protected function attractionPrompt(string $name, string $location, string $categoryHint, string $system): string
    {
        return <<<PROMPT
        {$system}

        Generate content for a tourist attraction called "{$name}" {$location}{$categoryHint}.

        Return a JSON object with these exact keys:
        - "description": A compelling 2-3 sentence summary (plain text)
        - "content": Detailed HTML description (3-4 paragraphs using <p>, <h3>, <ul>/<li> tags) covering history, what to see, visitor tips
        - "address": A realistic street address {$location}
        - "phone": A Kenyan phone number (+254 format)
        - "email": A plausible email address for this attraction
        - "website": A plausible website URL
        - "entry_fee": Entry fee as a number in KES (e.g. 500), or null if free
        - "opening_hours": Opening hours string (e.g. "Daily 8:00 AM - 6:00 PM")
        PROMPT;
    }

    protected function accommodationPrompt(string $name, string $location, string $categoryHint, string $system): string
    {
        return <<<PROMPT
        {$system}

        Generate content for an accommodation called "{$name}" {$location}{$categoryHint}.

        Return a JSON object with these exact keys:
        - "description": A compelling 2-3 sentence summary (plain text)
        - "content": Detailed HTML description (3-4 paragraphs using <p>, <h3>, <ul>/<li> tags) covering rooms, facilities, nearby attractions
        - "address": A realistic street address {$location}
        - "phone": A Kenyan phone number (+254 format)
        - "email": A plausible email address
        - "website": A plausible website URL
        - "price_from": Lowest room price per night in KES as a number (e.g. 3500)
        - "price_to": Highest room price per night in KES as a number (e.g. 25000)
        - "star_rating": Star rating as integer 1-5
        - "rooms_count": Number of rooms as integer
        - "amenities": Array of amenity strings (e.g. ["WiFi", "Pool", "Restaurant", "Beach Access"])
        PROMPT;
    }

    protected function businessPrompt(string $name, string $location, string $categoryHint, string $system): string
    {
        return <<<PROMPT
        {$system}

        Generate content for a business called "{$name}" {$location}{$categoryHint}.

        Return a JSON object with these exact keys:
        - "description": A compelling 2-3 sentence summary (plain text)
        - "content": Detailed HTML description (3-4 paragraphs using <p>, <h3>, <ul>/<li> tags) covering services offered, history, what makes it special
        - "address": A realistic street address {$location}
        - "phone": A Kenyan phone number (+254 format)
        - "email": A plausible email address
        - "website": A plausible website URL
        - "opening_hours": Object with day keys and hours values, e.g. {"Monday": "8:00 AM - 5:00 PM", "Tuesday": "8:00 AM - 5:00 PM", "Saturday": "9:00 AM - 1:00 PM", "Sunday": "Closed"}
        - "registration_number": A plausible Kenyan business registration number (e.g. "PVT-2019-XXXXX")
        PROMPT;
    }

    protected function eventPrompt(string $name, string $location, string $categoryHint, string $system): string
    {
        return <<<PROMPT
        {$system}

        Generate content for an event called "{$name}" {$location}{$categoryHint}.

        Return a JSON object with these exact keys:
        - "description": A compelling 2-3 sentence summary (plain text)
        - "content": Detailed HTML description (3-4 paragraphs using <p>, <h3>, <ul>/<li> tags) covering what to expect, program highlights, why to attend
        - "venue": Name of the venue where the event takes place
        - "address": A realistic street address for the venue {$location}
        - "ticket_price": Ticket price in KES as a number (e.g. 1500), or null if free
        - "organizer": Name of the organizing body or person
        - "organizer_phone": A Kenyan phone number (+254 format)
        - "organizer_email": Email address for the organizer
        PROMPT;
    }

    protected function articlePrompt(string $name, string $location, string $categoryHint, string $typeHint, string $system): string
    {
        return <<<PROMPT
        {$system}

        Generate content for an article titled "{$name}" about {$location}{$categoryHint}{$typeHint}.

        Return a JSON object with these exact keys:
        - "excerpt": A compelling 2-3 sentence excerpt/summary (plain text)
        - "content": Full article as HTML (5-7 paragraphs using <p>, <h2>, <h3>, <ul>/<li>, <blockquote> tags) with rich, informative content about the Kenya coast
        PROMPT;
    }

    protected function institutionPrompt(string $name, string $location, string $categoryHint, string $typeHint, string $system): string
    {
        return <<<PROMPT
        {$system}

        Generate content for an institution called "{$name}" {$location}{$categoryHint}{$typeHint}.

        Return a JSON object with these exact keys:
        - "description": A comprehensive 3-4 sentence description (plain text) covering what the institution does, its significance, and services
        - "address": A realistic street address {$location}
        - "phone": A Kenyan phone number (+254 format)
        - "email": A plausible institutional email address
        - "website": A plausible website URL
        PROMPT;
    }

    protected function servicePrompt(string $name, string $location, string $categoryHint, string $typeHint, string $system): string
    {
        return <<<PROMPT
        {$system}

        Generate content for a government/public service called "{$name}" {$location}{$categoryHint}{$typeHint}.

        Return a JSON object with these exact keys:
        - "description": A clear 2-3 sentence description of the service (plain text)
        - "process": HTML content (using <ol>/<li>, <p>, <h3> tags) describing the step-by-step process to access this service
        - "requirements": Array of requirement strings (e.g. ["National ID or Passport", "Completed application form", "Passport-size photos"])
        - "fees": Array of fee objects with "name" and "amount" keys (e.g. [{"name": "Application Fee", "amount": "500"}, {"name": "Processing Fee", "amount": "1000"}])
        - "contact_phone": A Kenyan phone number (+254 format)
        - "contact_email": A plausible government email address
        PROMPT;
    }
}
