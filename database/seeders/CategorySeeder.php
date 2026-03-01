<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Attraction categories
            ['name' => 'Beaches', 'type' => 'attraction', 'icon' => 'heroicon-o-sun'],
            ['name' => 'Heritage Sites', 'type' => 'attraction', 'icon' => 'heroicon-o-building-library'],
            ['name' => 'Nature & Wildlife', 'type' => 'attraction', 'icon' => 'heroicon-o-globe-africa'],
            ['name' => 'Parks & Reserves', 'type' => 'attraction', 'icon' => 'heroicon-o-map'],
            ['name' => 'Water Sports', 'type' => 'attraction', 'icon' => 'heroicon-o-bolt'],
            ['name' => 'Cultural Sites', 'type' => 'attraction', 'icon' => 'heroicon-o-home-modern'],

            // Business categories
            ['name' => 'Hotels & Resorts', 'type' => 'business', 'icon' => 'heroicon-o-building-office'],
            ['name' => 'Restaurants & Cafes', 'type' => 'business', 'icon' => 'heroicon-o-cake'],
            ['name' => 'Tour Operators', 'type' => 'business', 'icon' => 'heroicon-o-truck'],
            ['name' => 'Retail & Shopping', 'type' => 'business', 'icon' => 'heroicon-o-shopping-bag'],
            ['name' => 'Marine & Fisheries', 'type' => 'business', 'icon' => 'heroicon-o-globe-americas'],
            ['name' => 'Agriculture', 'type' => 'business', 'icon' => 'heroicon-o-sun'],
            ['name' => 'Technology & ICT', 'type' => 'business', 'icon' => 'heroicon-o-cpu-chip'],
            ['name' => 'Manufacturing', 'type' => 'business', 'icon' => 'heroicon-o-cog-6-tooth'],

            // Accommodation categories
            ['name' => 'Beach Resort', 'type' => 'accommodation', 'icon' => 'heroicon-o-sun'],
            ['name' => 'Hotel', 'type' => 'accommodation', 'icon' => 'heroicon-o-building-office-2'],
            ['name' => 'Guest House', 'type' => 'accommodation', 'icon' => 'heroicon-o-home'],
            ['name' => 'Eco-Lodge', 'type' => 'accommodation', 'icon' => 'heroicon-o-globe-africa'],
            ['name' => 'Villa', 'type' => 'accommodation', 'icon' => 'heroicon-o-home-modern'],
            ['name' => 'Hostel', 'type' => 'accommodation', 'icon' => 'heroicon-o-building-office'],

            // Event categories
            ['name' => 'Festival', 'type' => 'event', 'icon' => 'heroicon-o-sparkles'],
            ['name' => 'Cultural Event', 'type' => 'event', 'icon' => 'heroicon-o-musical-note'],
            ['name' => 'Sports', 'type' => 'event', 'icon' => 'heroicon-o-trophy'],
            ['name' => 'Conference', 'type' => 'event', 'icon' => 'heroicon-o-microphone'],
            ['name' => 'Exhibition', 'type' => 'event', 'icon' => 'heroicon-o-photo'],

            // Article categories
            ['name' => 'Travel Guide', 'type' => 'article', 'icon' => 'heroicon-o-map'],
            ['name' => 'Culture & Heritage', 'type' => 'article', 'icon' => 'heroicon-o-book-open'],
            ['name' => 'Food & Cuisine', 'type' => 'article', 'icon' => 'heroicon-o-cake'],
            ['name' => 'News', 'type' => 'article', 'icon' => 'heroicon-o-newspaper'],
            ['name' => 'Blue Economy', 'type' => 'article', 'icon' => 'heroicon-o-globe-americas'],

            // Institution categories
            ['name' => 'Primary School', 'type' => 'institution', 'icon' => 'heroicon-o-academic-cap'],
            ['name' => 'Secondary School', 'type' => 'institution', 'icon' => 'heroicon-o-academic-cap'],
            ['name' => 'University', 'type' => 'institution', 'icon' => 'heroicon-o-building-library'],
            ['name' => 'TVET', 'type' => 'institution', 'icon' => 'heroicon-o-wrench-screwdriver'],
            ['name' => 'Hospital', 'type' => 'institution', 'icon' => 'heroicon-o-heart'],
            ['name' => 'Health Centre', 'type' => 'institution', 'icon' => 'heroicon-o-plus-circle'],

            // Service categories
            ['name' => 'County Government', 'type' => 'service', 'icon' => 'heroicon-o-building-office-2'],
            ['name' => 'National Government', 'type' => 'service', 'icon' => 'heroicon-o-flag'],
            ['name' => 'Healthcare', 'type' => 'service', 'icon' => 'heroicon-o-heart'],
            ['name' => 'Emergency', 'type' => 'service', 'icon' => 'heroicon-o-exclamation-triangle'],
            ['name' => 'Transport', 'type' => 'service', 'icon' => 'heroicon-o-truck'],
        ];

        foreach ($categories as $i => $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'] . '-' . $category['type'])],
                array_merge($category, [
                    'slug' => Str::slug($category['name'] . '-' . $category['type']),
                    'sort_order' => $i,
                    'is_active' => true,
                ])
            );
        }
    }
}
