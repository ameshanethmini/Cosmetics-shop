<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DealOfTheDaySeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->update(['is_deal_of_the_day' => false]);

        $products = Product::where('is_active', true)->orderBy('id')->limit(4)->get();
        if ($products->isEmpty()) {
            $this->command->warn('No active products found. Add products first, then run this seeder again.');
            return;
        }

        $products->each(fn ($p) => $p->update(['is_deal_of_the_day' => true]));
        $this->command->info('Set ' . $products->count() . ' product(s) as Deal of the Day: ' . $products->pluck('name')->join(', '));
    }
}
