<?php

namespace Tests\Feature;

use App\Models\HairProduct;
use App\Models\Reservation;
use App\Models\Stylist;
use App\Models\Treatment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_displays_the_seeded_reservation_choices(): void
    {
        $this->seed();

        $response = $this->get(route('reservations.index'));

        $response->assertOk()
            ->assertSee('Senior Stylist')
            ->assertSee('Bebas / Tersedia Saja')
            ->assertSee('Potong Rambut Wanita')
            ->assertSee('Bleaching / Fashion Color')
            ->assertSee('Shampoo Anti-Ketombe')
            ->assertSee('80.000')
            ->assertSee('45 menit')
            ->assertSee('65.000')
            ->assertSee('data-price="80000"', false)
            ->assertSee('data-extra-fee="35000"', false)
            ->assertSee('id="booking-estimate"', false)
            ->assertSee('Member Gold / VIP')
            ->assertSee('19:00');
    }

    public function test_booking_persists_member_tier_and_updates_product_stock(): void
    {
        $this->seed();
        $treatment = Treatment::where('name', 'Potong Rambut Wanita')->firstOrFail();
        $product = HairProduct::where('name', 'Shampoo Anti-Ketombe')->firstOrFail();
        $initialStock = $product->stock;

        $this->from(route('reservations.index'))
            ->post(route('reservations.store'), [
                'customer_name' => 'Test Reservasi',
                'customer_phone' => '081111222233',
                'stylist_id' => 'any',
                'treatment_id' => $treatment->id,
                'hair_product_id' => $product->id,
                'reservation_date' => now()->addDay()->toDateString(),
                'time_slot' => '09:00',
                'membership_tier' => 'gold',
                'is_member' => '0',
            ])
            ->assertRedirect(route('reservations.index'))
            ->assertSessionHas('success');

        $reservation = Reservation::where('customer_phone', '081111222233')->firstOrFail();

        $this->assertSame('gold', $reservation->membership_tier);
        $this->assertTrue((bool) $reservation->is_member);
        $this->assertSame(
            (int) Stylist::where('is_active', true)->orderBy('id')->value('id'),
            (int) $reservation->stylist_id
        );
        $this->assertSame($initialStock - 1, (int) $product->fresh()->stock);
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'stylist_id' => Stylist::where('is_active', true)->orderBy('id')->value('id'),
            'treatment_id' => $treatment->id,
            'hair_product_id' => $product->id,
        ]);
    }

    public function test_a_busy_slot_is_rejected_without_using_more_stock(): void
    {
        $this->seed();
        $stylist = Stylist::where('is_active', true)->orderBy('id')->firstOrFail();
        $treatment = Treatment::where('name', 'Potong Rambut Wanita')->firstOrFail();
        $date = now()->addDays(2)->toDateString();

        Reservation::create([
            'customer_name' => 'Existing Booking',
            'customer_phone' => '081111000000',
            'stylist_id' => $stylist->id,
            'treatment_id' => $treatment->id,
            'reservation_date' => $date,
            'time_slot' => '10:00',
            'is_member' => false,
            'membership_tier' => 'regular',
            'loyalty_points' => 3,
            'total_price' => 80000,
            'status' => 'confirmed',
        ]);

        $response = $this->from(route('reservations.index'))
            ->post(route('reservations.store'), [
                'customer_name' => 'Second Booking',
                'customer_phone' => '081111000001',
                'stylist_id' => $stylist->id,
                'treatment_id' => $treatment->id,
                'reservation_date' => $date,
                'time_slot' => '10:00',
                'membership_tier' => 'regular',
                'is_member' => '0',
            ]);

        $response->assertRedirect(route('reservations.index'))
            ->assertSessionHasErrors('reservation');

        $this->assertDatabaseMissing('reservations', [
            'customer_phone' => '081111000001',
        ]);
    }

    public function test_reservation_list_can_search_customer_name_or_phone(): void
    {
        $this->seed();
        $stylist = Stylist::where('is_active', true)->firstOrFail();
        $treatment = Treatment::firstOrFail();

        foreach ([
            ['Nadia Searchable', '081234567890', '09:00'],
            ['Rani Other', '089876543210', '10:00'],
        ] as [$name, $phone, $slot]) {
            Reservation::create([
                'customer_name' => $name,
                'customer_phone' => $phone,
                'stylist_id' => $stylist->id,
                'treatment_id' => $treatment->id,
                'reservation_date' => now()->addDay()->toDateString(),
                'time_slot' => $slot,
                'is_member' => false,
                'membership_tier' => 'regular',
                'loyalty_points' => 0,
                'total_price' => 80000,
                'status' => 'confirmed',
            ]);
        }

        $this->get(route('reservations.index', ['search' => '081234567890']))
            ->assertOk()
            ->assertSee('Nadia Searchable')
            ->assertDontSee('Rani Other');
    }

    public function test_reservation_list_can_filter_by_exact_date(): void
    {
        $this->seed();
        $stylist = Stylist::where('is_active', true)->firstOrFail();
        $treatment = Treatment::firstOrFail();
        $selectedDate = now()->addDay()->toDateString();

        foreach ([
            ['Selected Date Booking', '081234567891', $selectedDate, '09:00'],
            ['Other Date Booking', '081234567892', now()->addDays(2)->toDateString(), '10:00'],
        ] as [$name, $phone, $date, $slot]) {
            Reservation::create([
                'customer_name' => $name,
                'customer_phone' => $phone,
                'stylist_id' => $stylist->id,
                'treatment_id' => $treatment->id,
                'reservation_date' => $date,
                'time_slot' => $slot,
                'is_member' => false,
                'membership_tier' => 'regular',
                'loyalty_points' => 0,
                'total_price' => 80000,
                'status' => 'confirmed',
            ]);
        }

        $this->get(route('reservations.index', ['date' => $selectedDate]))
            ->assertOk()
            ->assertSee('Selected Date Booking')
            ->assertDontSee('Other Date Booking');
    }

    public function test_reservation_list_can_filter_by_status(): void
    {
        $this->seed();
        $stylist = Stylist::where('is_active', true)->firstOrFail();
        $treatment = Treatment::firstOrFail();

        foreach ([
            ['Confirmed Booking', '081234567893', 'confirmed', '09:00'],
            ['Cancelled Booking', '081234567894', 'cancelled', '10:00'],
        ] as [$name, $phone, $status, $slot]) {
            Reservation::create([
                'customer_name' => $name,
                'customer_phone' => $phone,
                'stylist_id' => $stylist->id,
                'treatment_id' => $treatment->id,
                'reservation_date' => now()->addDay()->toDateString(),
                'time_slot' => $slot,
                'is_member' => false,
                'membership_tier' => 'regular',
                'loyalty_points' => 0,
                'total_price' => 80000,
                'status' => $status,
            ]);
        }

        $this->get(route('reservations.index', ['status' => 'cancelled']))
            ->assertOk()
            ->assertSee('Cancelled Booking')
            ->assertDontSee('Confirmed Booking');

        $this->get(route('reservations.index', ['status' => 'unknown']))
            ->assertSessionHasErrors('status');
    }

    public function test_reservation_list_can_filter_by_stylist(): void
    {
        $this->seed();
        $stylists = Stylist::where('is_active', true)->orderBy('id')->take(2)->get();
        $treatment = Treatment::firstOrFail();

        foreach ([
            ['Selected Stylist Booking', '081234567895', $stylists[0], '09:00'],
            ['Other Stylist Booking', '081234567896', $stylists[1], '10:00'],
        ] as [$name, $phone, $stylist, $slot]) {
            Reservation::create([
                'customer_name' => $name,
                'customer_phone' => $phone,
                'stylist_id' => $stylist->id,
                'treatment_id' => $treatment->id,
                'reservation_date' => now()->addDay()->toDateString(),
                'time_slot' => $slot,
                'is_member' => false,
                'membership_tier' => 'regular',
                'loyalty_points' => 0,
                'total_price' => 80000,
                'status' => 'confirmed',
            ]);
        }

        $this->get(route('reservations.index', ['stylist' => $stylists[0]->id]))
            ->assertOk()
            ->assertSee('Selected Stylist Booking')
            ->assertDontSee('Other Stylist Booking');
    }

    public function test_reservation_list_can_filter_by_treatment(): void
    {
        $this->seed();
        $stylist = Stylist::where('is_active', true)->firstOrFail();
        $treatments = Treatment::orderBy('id')->take(2)->get();

        foreach ([
            ['Selected Treatment Booking', '081234567897', $treatments[0], '09:00'],
            ['Other Treatment Booking', '081234567898', $treatments[1], '10:00'],
        ] as [$name, $phone, $treatment, $slot]) {
            Reservation::create([
                'customer_name' => $name,
                'customer_phone' => $phone,
                'stylist_id' => $stylist->id,
                'treatment_id' => $treatment->id,
                'reservation_date' => now()->addDay()->toDateString(),
                'time_slot' => $slot,
                'is_member' => false,
                'membership_tier' => 'regular',
                'loyalty_points' => 0,
                'total_price' => 80000,
                'status' => 'confirmed',
            ]);
        }

        $this->get(route('reservations.index', ['treatment' => $treatments[0]->id]))
            ->assertOk()
            ->assertSee('Selected Treatment Booking')
            ->assertDontSee('Other Treatment Booking');
    }

    public function test_reservation_list_is_paginated_and_retains_filters(): void
    {
        $this->seed();
        $stylist = Stylist::where('is_active', true)->firstOrFail();
        $treatment = Treatment::firstOrFail();

        for ($index = 1; $index <= 12; $index++) {
            Reservation::create([
                'customer_name' => 'Page Result ' . $index,
                'customer_phone' => '08123456' . str_pad((string) $index, 4, '0', STR_PAD_LEFT),
                'stylist_id' => $stylist->id,
                'treatment_id' => $treatment->id,
                'reservation_date' => now()->addDay()->toDateString(),
                'time_slot' => '09:00',
                'is_member' => false,
                'membership_tier' => 'regular',
                'loyalty_points' => 0,
                'total_price' => 80000,
                'status' => 'confirmed',
            ]);
        }

        $response = $this->get(route('reservations.index', ['search' => 'Page Result']));
        $response->assertOk()
            ->assertSee('12 reservasi')
            ->assertSee('pagination');

        $reservations = $response->viewData('reservations');
        $this->assertSame(10, $reservations->count());
        $this->assertSame(12, $reservations->total());

        parse_str(parse_url($reservations->url(2), PHP_URL_QUERY), $pageQuery);
        $this->assertSame('Page Result', $pageQuery['search']);
    }

    public function test_reservation_summary_reports_total_today_and_confirmed_counts(): void
    {
        $this->seed();
        $stylist = Stylist::where('is_active', true)->firstOrFail();
        $treatment = Treatment::firstOrFail();

        foreach ([
            ['Today Confirmed', '081234567899', now()->toDateString(), '09:00', 'confirmed'],
            ['Future Cancelled', '081234567800', now()->addDay()->toDateString(), '10:00', 'cancelled'],
        ] as [$name, $phone, $date, $slot, $status]) {
            Reservation::create([
                'customer_name' => $name,
                'customer_phone' => $phone,
                'stylist_id' => $stylist->id,
                'treatment_id' => $treatment->id,
                'reservation_date' => $date,
                'time_slot' => $slot,
                'is_member' => false,
                'membership_tier' => 'regular',
                'loyalty_points' => 0,
                'total_price' => 80000,
                'status' => $status,
            ]);
        }

        $response = $this->get(route('reservations.index'));
        $summary = $response->viewData('reservationSummary');

        $this->assertSame(2, $summary['total']);
        $this->assertSame(1, $summary['today']);
        $this->assertSame(1, $summary['confirmed']);
    }

    public function test_booking_rejects_invalid_phone_and_accepts_formatted_international_number(): void
    {
        $this->seed();
        $treatment = Treatment::firstOrFail();
        $booking = [
            'customer_name' => 'Phone Validation',
            'customer_phone' => '1234abcd',
            'stylist_id' => 'any',
            'treatment_id' => $treatment->id,
            'reservation_date' => now()->addDay()->toDateString(),
            'time_slot' => '09:00',
            'membership_tier' => 'regular',
        ];

        $this->from(route('reservations.index'))
            ->post(route('reservations.store'), $booking)
            ->assertRedirect(route('reservations.index'))
            ->assertSessionHasErrors('customer_phone');

        $booking['customer_phone'] = '+62 (812) 3456-7890';
        $this->post(route('reservations.store'), $booking)
            ->assertRedirect(route('reservations.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reservations', [
            'customer_phone' => '+62 (812) 3456-7890',
        ]);
    }
}
