<?php

namespace App\Http\Controllers;

use App\Models\HairProduct;
use App\Models\Reservation;
use App\Models\Stylist;
use App\Models\Treatment;
use App\Contracts\StylistScheduleInterface;
use App\Exceptions\BookingException;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public const DEFAULT_SLOTS = \App\Services\ReservationSchedule::SLOTS;

    public function __construct(private \App\Services\ReservationBookingService $bookingService)
    {
    }

    public function isSlotAvailable(int $stylistId, string $date, string $timeSlot): bool
    {
        return $this->bookingService->isSlotAvailable($stylistId, $date, $timeSlot);
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:120',
            'date' => 'nullable|date_format:Y-m-d',
            'status' => ['nullable', Rule::in(Reservation::STATUSES)],
            'stylist' => 'nullable|integer|exists:stylists,id',
            'treatment' => 'nullable|integer|exists:treatments,id',
        ]);
        $stylists = Stylist::where('is_active', true)->orderBy('id')->get();
        $filterStylists = Stylist::orderBy('id')->get();
        $treatments = Treatment::orderBy('id')->get();
        $products = HairProduct::where('stock', '>', 0)->orderBy('id')->get();
        $reservationSummary = [
            'total' => Reservation::count(),
            'today' => Reservation::whereDate('reservation_date', now()->toDateString())->count(),
            'confirmed' => Reservation::where('status', 'confirmed')->count(),
        ];
        $reservations = Reservation::with(['stylist', 'treatment', 'hairProduct'])
            ->when($filters['search'] ?? null, function (Builder $query, string $search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('customer_name', 'like', '%' . $search . '%')
                        ->orWhere('customer_phone', 'like', '%' . $search . '%');
                });
            })
            ->when($filters['date'] ?? null, function (Builder $query, string $date) {
                $query->whereDate('reservation_date', $date);
            })
            ->when($filters['status'] ?? null, function (Builder $query, string $status) {
                $query->where('status', $status);
            })
            ->when($filters['stylist'] ?? null, function (Builder $query, int $stylistId) {
                $query->where('stylist_id', $stylistId);
            })
            ->when($filters['treatment'] ?? null, function (Builder $query, int $treatmentId) {
                $query->where('treatment_id', $treatmentId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        $timeSlots = \App\Services\ReservationSchedule::slots();

        return view('reservations.index', compact('stylists', 'filterStylists', 'treatments', 'products', 'reservations', 'timeSlots', 'filters', 'reservationSummary'));
    }

    public function store(Request $request)
    {
        $activeStylistIds = Stylist::where('is_active', true)
            ->pluck('id')
            ->map(function ($id) {
                return (string) $id;
            })
            ->all();

        $validated = $request->validate([
            'customer_name' => 'required|string|max:120',
            'customer_phone' => [
                'required',
                'string',
                'max:25',
                function (string $attribute, string $value, \Closure $fail) {
                    $digits = preg_replace('/\D/', '', $value);
                    if (!preg_match('/^\+?[0-9][0-9\s().-]*$/', $value) || strlen($digits) < 8 || strlen($digits) > 15) {
                        $fail('Nomor telepon harus berisi 8 sampai 15 digit dan hanya menggunakan format nomor yang valid.');
                    }
                },
            ],
            'stylist_id' => ['required', Rule::in(array_merge($activeStylistIds, ['any']))],
            'treatment_id' => 'required|exists:treatments,id',
            'hair_product_id' => 'nullable|exists:hair_products,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'time_slot' => ['required', Rule::in(\App\Services\ReservationSchedule::slots())],
            'is_member' => 'nullable|boolean',
            'membership_tier' => 'nullable|in:regular,silver,gold',
        ]);

        $membershipTier = $validated['membership_tier'] ?? ($request->boolean('is_member') ? 'silver' : 'regular');
        $bookingData = new \App\Services\ReservationBookingData($validated, $membershipTier);

        try {
            $receipt = $this->bookingService->book($bookingData);
        } catch (BookingException $exception) {
            return back()->withInput()->withErrors(['reservation' => $exception->getMessage()]);
        }

        return redirect()->route('reservations.index')->with('success', $receipt->successMessage());
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $request->validate(['status' => ['required', Rule::in(Reservation::STATUSES)]]);
        $reservation->update(['status' => $request->status]);
        return back()->with('success', 'Status reservasi diperbarui.');
    }
}
