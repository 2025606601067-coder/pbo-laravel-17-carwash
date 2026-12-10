<?php

namespace Tests\Unit;

use App\Domain\Pricing\MembershipDiscountCalculator;
use App\Domain\Services\CeramicCoating;
use App\Domain\Services\ExpressWash;
use App\Exceptions\CarWashBusinessException;
use PHPUnit\Framework\TestCase;

class WashServiceTest extends TestCase
{
    public function test_express_wash_polymorphism_calculation(): void
    {
        $wash = new ExpressWash('Express Snow Wash', 50000, 1.2, 30, 'b 1234 cd', true);
        $this->assertEquals('B 1234 CD', $wash->getPlateNumber());
        $this->assertEquals(85000, $wash->calculateTotalCost());
        $this->assertEquals(51, $wash->estimateDurationMinutes());
    }

    public function test_ceramic_coating_polymorphism_calculation(): void
    {
        $coating = new CeramicCoating('Nano Ceramic', 1500000, 1.0, 180, 'BE 999 XX', 3);
        $this->assertEquals(2200000, $coating->calculateTotalCost());
        $this->assertEquals(315, $coating->estimateDurationMinutes());
    }

    public function test_negative_price_throws_custom_exception(): void
    {
        $this->expectException(CarWashBusinessException::class);
        new ExpressWash('Invalid', -10000, 1.0, 30, 'B 1 AA');
    }

    public function test_membership_discount_calculator(): void
    {
        $calc = new MembershipDiscountCalculator();
        $this->assertEquals(20000, $calc->calculateDiscount(100000, 'platinum'));
    }
}