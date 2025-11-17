<?php

namespace Tests\Unit\Models;

use App\Models\Reservation;
use App\Models\UsageReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsageReportTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_belongs_to_a_reservation()
    {
        $reservation = Reservation::factory()->create();
        $report = UsageReport::factory()->create(['reservation_id' => $reservation->id]);

        $this->assertInstanceOf(Reservation::class, $report->reservation);
    }
}
