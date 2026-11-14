<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Season;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class InnSetupSeeder extends Seeder
{
    public function run(): void
    {
        // Money rules the manager can change later
        $settings = [
            'tax_rate' => '8',
            'deposit_percent' => '20',
            'weekend_extra' => '20',
            'cancel_window_days' => '3',
            'late_cancel_percent' => '50',
            'early_checkin_fee' => '25',
            'late_checkout_fee' => '25',
            'rebooking_fee' => '25',
            'hold_minutes' => '30',
        ];

        foreach ($settings as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }

        // Hunting season costs more. The manager updates the dates each year
        Season::create([
            'name' => 'Hunting season',
            'start_date' => '2026-10-10',
            'end_date' => '2026-12-31',
            'percent_increase' => 15,
        ]);

        Season::create([
            'name' => 'Hunting season',
            'start_date' => '2027-10-09',
            'end_date' => '2027-12-31',
            'percent_increase' => 15,
        ]);

        $faqs = [
            [
                'question' => 'How much is the deposit?',
                'answer' => 'A 20% deposit on the room price is due when you book. You can also pay in full. Any balance, including lodging tax, is paid at check-in.',
            ],
            [
                'question' => 'What is the cancellation policy?',
                'answer' => 'Cancel for free up to 3 days before check-in. Inside 3 days, the fee is half of one night.',
            ],
            [
                'question' => 'Can I change my dates?',
                'answer' => 'Yes, up to 3 days before check-in. Moving your stay is free. Adding one night is free. Adding more than one night needs a 20% deposit on the new nights. Removing a night costs half of that night.',
            ],
            [
                'question' => 'What are the check-in and check-out times?',
                'answer' => 'Check-in is at 3 PM and check-out is at 11 AM. Early check-in and late check-out are $25 each. Ask the front desk.',
            ],
            [
                'question' => 'What if I miss my stay?',
                'answer' => 'If you don\'t arrive, we keep the deposit. Give us a call and we\'ll try to rebook you for a $25 fee.',
            ],
            [
                'question' => 'Can I hunt on the property?',
                'answer' => 'Yes, on marked sections in the fall. A valid Montana hunting license is required. Ask the front desk for the map, rules, and a guide.',
            ],
        ];

        foreach ($faqs as $index => $faq) {
            $faq['sort_order'] = $index;
            Faq::create($faq);
        }
    }
}