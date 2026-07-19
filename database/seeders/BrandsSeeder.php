<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandsSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'CeraVe', 'slug' => 'cerave', 'sort_order' => 1],
            ['name' => 'The Ordinary', 'slug' => 'the-ordinary', 'sort_order' => 2],
            ['name' => 'Cosrx', 'slug' => 'cosrx', 'sort_order' => 3],
            ['name' => 'Medicube', 'slug' => 'medicube', 'sort_order' => 4],
            ['name' => 'Centella', 'slug' => 'centella', 'sort_order' => 5],
            ['name' => 'Anua', 'slug' => 'anua', 'sort_order' => 6],
            ['name' => 'St Ives', 'slug' => 'st-ives', 'sort_order' => 7],
            ['name' => 'Vaseline', 'slug' => 'vaseline', 'sort_order' => 8],
            ['name' => 'Garnier', 'slug' => 'garnier', 'sort_order' => 9],
            ['name' => 'La Roche-Posay', 'slug' => 'la-roche-posay', 'sort_order' => 10],
            ['name' => 'Neutrogena', 'slug' => 'neutrogena', 'sort_order' => 11],
        ];

        foreach ($brands as $data) {
            Brand::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['is_active' => true])
            );
        }
    }
}
