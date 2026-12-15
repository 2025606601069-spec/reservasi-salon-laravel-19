<?php

namespace App\Services;

use App\Contracts\StylistScheduleInterface;
use App\Exceptions\BookingException;
use App\Models\HairProduct;
use App\Models\Reservation;
use App\Models\Stylist;
use App\Models\Treatment;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class ReservationBookingService implements StylistScheduleInterface
{
    public function __construct(private TreatmentPricingFactory $pricingFactory)
    {
    }

    public function isSlotAvailable(int $stylistId, string $date, string $timeSlot): bool
    {
        return !Reservation::where('stylist_id', $stylistId)
            ->where('reservation_date', $date)
            ->where('time_slot', $timeSlot)
            ->where('status', '!=', 'cancelled')
            ->exists();
    }

    public function availableSlots(int $stylistId, string $date): array
    {
        $booked = Reservation::where('stylist_id', $stylistId)
            ->where('reservation_date', $date)
            ->where('status', '!=', 'cancelled')
            ->pluck('time_slot')
            ->toArray();

        return array_values(array_diff(ReservationSchedule::slots(), $booked));
    }

    public function book(ReservationBookingData $data): BookingReceipt
    {
        try {
            return DB::transaction(function () use ($data) {
                $stylistQuery = Stylist::where('is_active', true)
                    ->orderBy('id')
                    ->lockForUpdate();

                if ($data->stylistChoice() !== 'any') {
                    $stylistQuery->whereKey((int) $data->stylistChoice());
                }

                $stylist = $stylistQuery->get()->first(function (Stylist $candidate) use ($data) {
                    return $this->isSlotAvailable(
                        (int) $candidate->id,
                        $data->reservationDate(),
                        $data->timeSlot()
                    );
                });

                if (!$stylist) {
                    throw new BookingException('Slot jadwal pada stylist/kapster tersebut sudah terisi.');
                }

                $treatment = Treatment::find($data->treatmentId());
                if (!$treatment) {
                    throw new BookingException('Treatment yang dipilih sudah tidak tersedia.');
                }

                $product = null;
                if ($data->hairProductId() !== null) {
                    $product = HairProduct::whereKey($data->hairProductId())
                        ->lockForUpdate()
                        ->first();

                    if (!$product || $product->stock < 1) {
                        throw new BookingException('Produk yang dipilih sudah tidak tersedia.');
                    }
                }

                $treatmentPrice = $this->pricingFactory->make($treatment);
                $isMember = $data->membershipTier() !== 'regular';
                $totalPrice = $treatmentPrice->calculateTotalPrice($isMember);
                $points = $treatmentPrice->loyaltyPointsEarned();

                if ($product) {
                    $totalPrice += (int) $product->price;
                    $points += max(1, intdiv((int) $product->price, 50000));
                    $product->decrement('stock');
                }

                $previousPoints = (int) Reservation::where('customer_phone', $data->customerPhone())
                    ->sum('loyalty_points');

                $reservation = Reservation::create([
                    'customer_name' => $data->customerName(),
                    'customer_phone' => $data->customerPhone(),
                    'stylist_id' => $stylist->id,
                    'treatment_id' => $treatment->id,
                    'hair_product_id' => $product ? $product->id : null,
                    'reservation_date' => $data->reservationDate(),
                    'time_slot' => $data->timeSlot(),
                    'is_member' => $isMember,
                    'membership_tier' => $data->membershipTier(),
                    'loyalty_points' => $points,
                    'total_price' => $totalPrice,
                    'status' => 'confirmed',
                ]);

                return new BookingReceipt(
                    $reservation,
                    $totalPrice,
                    $points,
                    $previousPoints + $points
                );
            });
        } catch (QueryException $exception) {
            report($exception);

            throw new BookingException(
                'Reservasi tidak dapat disimpan karena terjadi masalah database. Silakan coba kembali.',
                0,
                $exception
            );
        }
    }
}
