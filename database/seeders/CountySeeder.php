<?php

namespace Database\Seeders;

use App\Models\County;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CountySeeder extends Seeder
{
    public function run(): void
    {
        $counties = [
            [
                'name' => 'Mombasa',
                'county_code' => 1,
                'capital' => 'Mombasa',
                'description' => 'Kenya\'s second-largest city and principal port. A historic coastal city blending Swahili, Arab, Portuguese, and British influences with stunning beaches and rich cultural heritage.',
                'area_sq_km' => 229.7,
                'population' => 1208333,
                'latitude' => -4.0435,
                'longitude' => 39.6682,
                'image' => 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=800&q=80',
            ],
            [
                'name' => 'Kwale',
                'county_code' => 2,
                'capital' => 'Kwale',
                'description' => 'Home to the stunning Diani Beach, Shimba Hills National Reserve, and sacred Kaya forests. A county of pristine coastline, diverse wildlife, and deep-rooted Digo and Duruma cultures.',
                'area_sq_km' => 8270.3,
                'population' => 866820,
                'latitude' => -4.1816,
                'longitude' => 39.4602,
                'image' => 'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?w=800&q=80',
            ],
            [
                'name' => 'Kilifi',
                'county_code' => 3,
                'capital' => 'Kilifi',
                'description' => 'A vibrant coastal county known for its creek, Watamu Marine National Park, Gede Ruins, and Arabuko-Sokoke Forest. A growing hub for eco-tourism and water sports.',
                'area_sq_km' => 12245.9,
                'population' => 1453787,
                'latitude' => -3.5107,
                'longitude' => 39.9093,
                'image' => 'https://images.unsplash.com/photo-1505881502353-a1986add3762?w=800&q=80',
            ],
            [
                'name' => 'Tana River',
                'county_code' => 4,
                'capital' => 'Hola',
                'description' => 'Kenya\'s largest county by area along the Tana River. Known for the Tana River Primate Reserve, diverse wildlife, and the Pokomo, Orma, and Wardei communities.',
                'area_sq_km' => 35375.8,
                'population' => 315943,
                'latitude' => -1.5003,
                'longitude' => 40.0310,
                'image' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80',
            ],
            [
                'name' => 'Lamu',
                'county_code' => 5,
                'capital' => 'Lamu',
                'description' => 'Home to Lamu Old Town, a UNESCO World Heritage Site and one of the oldest Swahili settlements in East Africa. An archipelago of rich maritime heritage, dhow culture, and tranquil islands.',
                'area_sq_km' => 6273.1,
                'population' => 143920,
                'latitude' => -2.2717,
                'longitude' => 40.9020,
                'image' => 'https://images.unsplash.com/photo-1711802536772-0ef59886bc1b?w=800&q=80',
            ],
            [
                'name' => 'Taita Taveta',
                'county_code' => 6,
                'capital' => 'Wundanyi',
                'description' => 'Gateway to Tsavo East and Tsavo West National Parks, Africa\'s largest wildlife sanctuary. Home to the Taita Hills, Lake Jipe, and the unique Taita culture.',
                'area_sq_km' => 17083.9,
                'population' => 340671,
                'latitude' => -3.3961,
                'longitude' => 38.5670,
                'image' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=800&q=80',
            ],
        ];

        foreach ($counties as $county) {
            County::updateOrCreate(
                ['county_code' => $county['county_code']],
                array_merge($county, [
                    'slug' => Str::slug($county['name']),
                    'is_active' => true,
                ])
            );
        }
    }
}
