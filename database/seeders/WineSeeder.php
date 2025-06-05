<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('wines')->insert([
            [
                'Name' => 'Château Margaux',
                'Year' => 2015,
                'Quantity' => 5,
                'Winery' => 'Château Margaux',
                'Grape' => 'Cabernet Sauvignon',
                'Price' => 599.99,
                'Shop' => 'Fine Wines & Spirits',
                'Qualification' => 'Grand Cru',
                'Kind' => 'Red',
                'Type' => 'Dry',
                'Size' => '750ml',
                'ShelfLifeStart' => '2024-01-01',
                'ShelfLifeEnd' => '2035-12-31',
                'Region' => 'Bordeaux',
                'Country' => 'France',
                'Storage' => 'Cellar',
                'Comment' => 'Excellent vintage, perfect for aging',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'Name' => 'Dom Pérignon',
                'Year' => 2012,
                'Quantity' => 3,
                'Winery' => 'Moët & Chandon',
                'Grape' => 'Chardonnay, Pinot Noir',
                'Price' => 199.99,
                'Shop' => 'Luxury Wines',
                'Qualification' => 'Prestige Cuvée',
                'Kind' => 'Sparkling',
                'Type' => 'Brut',
                'Size' => '750ml',
                'ShelfLifeStart' => '2024-01-01',
                'ShelfLifeEnd' => '2030-12-31',
                'Region' => 'Champagne',
                'Country' => 'France',
                'Storage' => 'Refrigerated',
                'Comment' => 'Perfect for celebrations',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
