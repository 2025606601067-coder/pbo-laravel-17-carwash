<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Domain\Services\CeramicCoatingService;
use App\Domain\Services\ExpressWashService;
use App\Exceptions\BayUnavailableException;
use App\Models\User;
use App\Models\WashBay;
use App\Services\QueueManagementService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarWashWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_polymorphism_express_wash_vs_ceramic_coating(): void
    {
        $express = new ExpressWashService('Express Test', 60000, 30, 1.2, 10, true);
        $coating = new CeramicCoatingService('Coating Test', 1000000, 120, 1.2, 10, 2);

        $this->assertEquals(82000.0, $express->calculateTotalCost());
        $this->assertEquals(1550000.0, $coating->calculateTotalCost());
        $this->assertEquals(40, $express->estimateDurationMinutes());
        $this->assertEquals(200, $coating->estimateDurationMinutes());
    }

    public function test_occupied_bay_throws_custom_exception(): void
    {
        $this->seed(DatabaseSeeder::class);
        $occupiedBay = WashBay::where('status', 'occupied')->firstOrFail();
        $staff = User::firstOrFail();

        $this->expectException(BayUnavailableException::class);

        app(QueueManagementService::class)->enqueueVehicle([
            'plate_number' => 'B 9999 TEST',
            'customer_name' => 'Penguji Sistem',
            'vehicle_type_id' => 1,
            'service_package_id' => 1,
            'wash_bay_id' => $occupiedBay->id,
            'staff_id' => $staff->id,
        ]);
    }
}