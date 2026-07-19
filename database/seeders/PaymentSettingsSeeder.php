<?php

namespace Database\Seeders;

use App\Models\PaymentSetting;
use Illuminate\Database\Seeder;

class PaymentSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'bank_instructions_en' => 'Transfer the total amount to the account above. After payment, upload your deposit slip from My Account → Orders → this order. We will confirm your payment after verification.',
            'bank_instructions_si' => 'ඉහත ගිණුමට මුළු මුදල බාර්ගන්න. ගෙවීමෙන් පසු මගේ ගිණුම → ඇණවුම් → මෙම ඇණවුමෙන් ඔබේ තැන්පතු ස්ලිප් එක උඩුගත කරන්න. සත්‍යාපනයෙන් පසු අපි ඔබේ ගෙවීම තහවුරු කරන්නෙමු.',
            'bank_instructions_ta' => 'மேலுள்ள கணக்கிற்கு மொத்த தொகையை பணம் மாற்றுங்கள். பணம் செலுத்திய பிறகு, எனது கணக்கு → ஆர்டர்கள் → இந்த ஆர்டரில் உங்கள் டெபாசிட் சீட்டை பதிவேற்றவும். சரிபார்ப்பிற்குப் பிறகு உங்கள் பணத்தை நாங்கள் உறுதிப்படுத்துவோம்.',
        ];

        foreach ($defaults as $key => $value) {
            PaymentSetting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
