<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\Season;
use App\Services\PriceCalculator;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Room prices: weekends, seasons, tax and deposit.
// No settings are saved in the test database, so the defaults are used:
// $20 weekend extra, 8% lodging tax, 20% deposit
class PriceCalculatorTest extends TestCase
{
    use RefreshDatabase;

    private function makeRoom(): Room
    {
        return Room::create([
            'name' => 'Room 101',
            'type' => 'basic',
            'beds' => 1,
            'max_guests' => 2,
            'price_per_night' => 140,
            'description' => 'A test room.',
            'is_active' => true,
        ]);
    }

    public function test_weeknight_is_the_normal_price(): void
    {
        $calculator = new PriceCalculator();

        // March 9, 2027 is a Tuesday
        $price = $calculator->nightPrice($this->makeRoom(), Carbon::parse('2027-03-09'));

        $this->assertEquals(140, $price);
    }

    public function test_friday_costs_20_more(): void
    {
        $calculator = new PriceCalculator();

        // March 12, 2027 is a Friday
        $price = $calculator->nightPrice($this->makeRoom(), Carbon::parse('2027-03-12'));

        $this->assertEquals(160, $price);
    }

    public function test_season_adds_its_percent(): void
    {
        Season::create([
            'name' => 'Test season',
            'start_date' => '2027-03-01',
            'end_date' => '2027-03-31',
            'percent_increase' => 15,
        ]);

        $calculator = new PriceCalculator();

        // Tuesday in the season: 140 + 15% = 161
        $price = $calculator->nightPrice($this->makeRoom(), Carbon::parse('2027-03-09'));

        $this->assertEquals(161, $price);
    }

    public function test_stay_adds_up_tax_and_deposit(): void
    {
        $calculator = new PriceCalculator();

        // Tuesday and Wednesday nights: 140 + 140 = 280
        $stay = $calculator->stay($this->makeRoom(), '2027-03-09', '2027-03-11');

        $this->assertCount(2, $stay['nights']);
        $this->assertEquals(280, $stay['subtotal']);
        $this->assertEquals(22.40, $stay['tax']);      // 8% of 280
        $this->assertEquals(302.40, $stay['total']);   // 280 + tax
        $this->assertEquals(56, $stay['deposit']);     // 20% of 280, not counting tax
    }

    public function test_check_out_day_is_not_charged(): void
    {
        $calculator = new PriceCalculator();

        // In Tuesday, out Wednesday: only Tuesday night counts
        $stay = $calculator->stay($this->makeRoom(), '2027-03-09', '2027-03-10');

        $this->assertCount(1, $stay['nights']);
        $this->assertEquals(140, $stay['subtotal']);
    }
}
