<?php

namespace App\Services;

use App\Models\Room;
use App\Models\Season;
use App\Models\Setting;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class PriceCalculator
{
    // Price for one night in one room
    public function nightPrice(Room $room, CarbonInterface $night): float
    {
        $price = (float) $room->price_per_night;

        // If this night is inside a season, add that season's percent
        $season = Season::where('start_date', '<=', $night->toDateString())
            ->where('end_date', '>=', $night->toDateString())
            ->first();

        if ($season) {
            $price = $price + ($price * $season->percent_increase / 100);
        }

        // Friday and Saturday nights cost a little more
        if ($night->isFriday() || $night->isSaturday()) {
            $price = $price + (float) Setting::get('weekend_extra', 20);
        }

        return round($price, 2);
    }

    // Full price for one room for the whole stay
    public function stay(Room $room, string $checkIn, string $checkOut): array
    {
        $night = Carbon::parse($checkIn);
        $lastDay = Carbon::parse($checkOut);

        $nights = [];
        $subtotal = 0;

        // The check-out day is not a night they stay, so stop before it
        while ($night->lt($lastDay)) {
            $price = $this->nightPrice($room, $night);
            $nights[] = ['date' => $night->toDateString(), 'price' => $price];
            $subtotal = $subtotal + $price;
            $night->addDay();
        }

        $taxRate = (float) Setting::get('tax_rate', 8);
        $depositPercent = (float) Setting::get('deposit_percent', 20);

        $tax = round($subtotal * $taxRate / 100, 2);

        return [
            'nights' => $nights,
            'subtotal' => round($subtotal, 2),
            'tax' => $tax,
            'total' => round($subtotal + $tax, 2),
            // Deposit is figured on the room price only, not the tax
            'deposit' => round($subtotal * $depositPercent / 100, 2),
        ];
    }
}