<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = [
            [
                'name' => 'Warsaw Pizza',
                'latitude' => 52.2297,
                'longitude' => 21.0122,
                'category' => 'pizza',
                'rating' => 4.5,
                'album_number' => '79049',
            ],
            [
                'name' => 'Krakow Sushi',
                'latitude' => 50.0647,
                'longitude' => 19.9450,
                'category' => 'sushi',
                'rating' => 4.8,
                'album_number' => '79049',
            ],
            [
                'name' => 'Katowice Burger',
                'latitude' => 50.2649,
                'longitude' => 19.0238,
                'category' => 'burger',
                'rating' => 4.2,
                'album_number' => '79049',
            ],
            [
                'name' => 'Gdansk Vegan',
                'latitude' => 54.3520,
                'longitude' => 18.6466,
                'category' => 'vegan',
                'rating' => 4.7,
                'album_number' => '79049',
            ],
            [
                'name' => 'Lodz Pasta',
                'latitude' => 51.7592,
                'longitude' => 19.4560,
                'category' => 'italian',
                'rating' => 4.1,
                'album_number' => '79049',
            ],
            [
                'name' => 'Poznan Grill',
                'latitude' => 52.4064,
                'longitude' => 16.9252,
                'category' => 'grill',
                'rating' => 4.3,
                'album_number' => '79049',
            ],
            [
                'name' => 'Wroclaw Cafe',
                'latitude' => 51.1079,
                'longitude' => 17.0385,
                'category' => 'cafe',
                'rating' => 4.6,
                'album_number' => '79049',
            ],
            [
                'name' => 'Sopot Seafood',
                'latitude' => 54.4416,
                'longitude' => 18.5601,
                'category' => 'seafood',
                'rating' => 4.4,
                'album_number' => '79049',
            ],
            [
                'name' => 'Lublin Vegan',
                'latitude' => 51.2465,
                'longitude' => 22.5684,
                'category' => 'vegan',
                'rating' => 4.0,
                'album_number' => '79049',
            ],
            [
                'name' => 'Bialystok Pizza',
                'latitude' => 53.1325,
                'longitude' => 23.1688,
                'category' => 'pizza',
                'rating' => 4.1,
                'album_number' => '79049',
            ],
        ];

        foreach ($restaurants as $restaurant) {
            Restaurant::create($restaurant);
        }
    }
}
