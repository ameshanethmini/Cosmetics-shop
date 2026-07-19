<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            ['code' => 'cod', 'label' => 'Cash on Delivery', 'is_active' => true, 'sort_order' => 1],
            ['code' => 'card', 'label' => 'Card (PayHere)', 'is_active' => true, 'sort_order' => 2],
            ['code' => 'bank', 'label' => 'Bank Transfer', 'is_active' => true, 'sort_order' => 3],
        ];

        foreach ($methods as $m) {
            PaymentMethod::updateOrCreate(
                ['code' => $m['code']],
                ['label' => $m['label'], 'is_active' => $m['is_active'], 'sort_order' => $m['sort_order']]
            );
        }
    }
}
