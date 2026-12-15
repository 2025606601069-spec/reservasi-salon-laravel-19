<?php

namespace Tests\Unit;

use App\Contracts\StylistScheduleInterface;
use App\Services\HaircoloringService;
use App\Services\HaircutService;
use App\Services\ReservationBookingService;
use App\Services\ReservationSchedule;
use App\Services\SalonTreatment;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class SalonTreatmentTest extends TestCase
{
    public function test_treatment_types_override_category_and_calculate_prices_polymorphically(): void
    {
        $haircut = new HaircutService('Cut', 45, 100000);
        $coloring = new HaircoloringService('Color', 120, 200000, 50000);

        $this->assertSame('Haircut & Styling', $haircut->category());
        $this->assertSame('Hair Coloring', $coloring->category());
        $this->assertSame(90000, $haircut->calculateTotalPrice(true));
        $this->assertSame(225000, $coloring->calculateTotalPrice(true));
        $this->assertSame(4, $haircut->loyaltyPointsEarned());
    }

    public function test_treatment_properties_are_accessed_through_validated_getters_and_setters(): void
    {
        $treatment = new HaircutService('Cut', 45, 80000);
        $treatment->setName('Trim');
        $treatment->setDurationMinutes(30);
        $treatment->setBasePrice(50000);

        $this->assertSame('Trim', $treatment->getName());
        $this->assertSame(30, $treatment->getDurationMinutes());
        $this->assertSame(50000, $treatment->getBasePrice());
        $this->expectException(InvalidArgumentException::class);
        $treatment->setBasePrice(-1);
    }

    public function test_domain_abstraction_contract_and_static_schedule_are_explicit(): void
    {
        $this->assertTrue((new ReflectionClass(SalonTreatment::class))->isAbstract());
        $this->assertTrue((new ReflectionClass(ReservationSchedule::class))->isFinal());
        $this->assertTrue((new ReflectionClass(StylistScheduleInterface::class))->isInterface());
        $this->assertArrayHasKey(
            StylistScheduleInterface::class,
            class_implements(ReservationBookingService::class)
        );
        $this->assertTrue(ReservationSchedule::contains('09:00'));
        $this->assertFalse(ReservationSchedule::contains('12:00'));
    }
}
