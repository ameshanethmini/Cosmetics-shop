<?php

namespace Database\Seeders;

use App\Models\ShippingDistrict;
use Illuminate\Database\Seeder;

class ShippingDistrictSeeder extends Seeder
{
    /** Sri Lanka 25 districts (alphabetical) */
    private const DISTRICTS = [
        'Ampara', 'Anuradhapura', 'Badulla', 'Batticaloa', 'Colombo',
        'Galle', 'Gampaha', 'Hambantota', 'Jaffna', 'Kalutara',
        'Kandy', 'Kegalle', 'Kilinochchi', 'Kurunegala', 'Mannar',
        'Matale', 'Matara', 'Monaragala', 'Mullaitivu', 'Nuwara Eliya',
        'Polonnaruwa', 'Puttalam', 'Ratnapura', 'Trincomalee', 'Vavuniya',
    ];

    public function run(): void
    {
        foreach (array_values(self::DISTRICTS) as $i => $name) {
            ShippingDistrict::updateOrCreate(
                ['name' => $name],
                ['price' => 350, 'sort_order' => $i + 1]
            );
        }
    }
}
