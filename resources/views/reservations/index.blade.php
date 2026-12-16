<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff7f9">
    <title>Reservasi Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --ink: #49363d;
            --muted: #927d84;
            --rose: #c76f88;
            --rose-dark: #ad536d;
            --rose-soft: #fff0f4;
            --line: #f2e3e8;
            --canvas: #fff7f9;
        }

        body {
            min-height: 100vh;
            background: var(--canvas);
            color: var(--ink);
            font-family: "Inter", "Segoe UI", sans-serif;
        }

        .page-shell { max-width: 1120px; }
        .eyebrow {
            color: var(--rose);
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .page-title {
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(2rem, 4vw, 3rem);
            letter-spacing: -.035em;
        }
        .page-subtitle { color: var(--muted); }
        .salon-mark {
            display: grid;
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            place-items: center;
            border: 1px solid #f1dce3;
            border-radius: 17px;
            background: linear-gradient(145deg, #fff 25%, #fff1f5);
            color: var(--rose);
            font-family: Georgia, serif;
            font-size: 1.45rem;
        }
        .panel {
            border: 1px solid var(--line);
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 12px 35px rgb(136 76 95 / 6%);
        }
        .panel-heading {
            border-bottom: 1px solid var(--line);
            padding: 1.35rem 1.5rem;
        }
        .panel-body { padding: 1.5rem; }
        .section-title {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 1.35rem;
        }
        .section-caption { color: var(--muted); font-size: .9rem; }
        .form-label {
            margin-bottom: .45rem;
            color: #514846;
            font-size: .88rem;
            font-weight: 600;
        }
        .form-control, .form-select {
            min-height: 48px;
            border-color: #efdee4;
            border-radius: 11px;
            color: var(--ink);
            font-size: .94rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #df9aab;
            box-shadow: 0 0 0 .22rem rgb(199 111 136 / 13%);
        }
        .member-option {
            display: flex;
            min-height: 48px;
            align-items: center;
            gap: .65rem;
            padding: .65rem .85rem;
            border: 1px solid var(--line);
            border-radius: 11px;
            color: #514846;
        }
        .form-check-input { width: 1.1rem; height: 1.1rem; margin-top: 0; }
        .form-check-input:checked {
            border-color: var(--rose);
            background-color: var(--rose);
        }
        .btn-rose {
            min-height: 48px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(135deg, #d27d95, #bd617d);
            color: #fff;
            font-weight: 600;
            transition: background .2s ease, transform .2s ease;
        }
        .btn-rose:hover, .btn-rose:focus {
            background: var(--rose-dark);
            color: #fff;
            transform: translateY(-1px);
        }
        .alert { border: 0; border-radius: 12px; }
        .alert-success { background: #fcecf1; color: #874b60; }
        .alert-danger { background: #fff0ef; color: #8d424b; }
        .table-wrap { overflow-x: auto; }
        .reservation-table { min-width: 680px; }
        .reservation-table thead th {
            padding: .9rem 1rem;
            border-bottom: 1px solid var(--line);
            background: #fff9fb;
            color: var(--muted);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .reservation-table tbody td {
            padding: 1rem;
            border-color: #f2ece9;
            color: #514846;
            vertical-align: middle;
        }
        .reservation-table tbody tr:last-child td { border-bottom: 0; }
        .customer-name { color: var(--ink); font-weight: 600; }
        .status-badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: .38rem .7rem;
            font-size: .76rem;
            font-weight: 700;
            white-space: nowrap;
        }
        .status-confirmed { background: #fceaf0; color: #a24f69; }
        .status-pending { background: #fff4e5; color: #896322; }
        .status-completed { background: #f0edf9; color: #65558d; }
        .status-cancelled { background: #f9eded; color: #984e55; }
        .status-default { background: #f7f1f3; color: #76656b; }
        .empty-state { padding: 2rem 1rem !important; color: var(--muted) !important; text-align: center; }
        .summary-card {
            height: 100%;
            padding: 1.15rem 1.25rem;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
        }
        .summary-label { color: var(--muted); font-size: .82rem; }
        .summary-value { color: var(--ink); font-family: Georgia, serif; font-size: 1.8rem; }

        @media (max-width: 575.98px) {
            .panel { border-radius: 16px; }
            .panel-heading, .panel-body { padding: 1.15rem; }
        }
    </style>
</head>
<body>
    <main class="container page-shell py-4 py-lg-5">
        <header class="d-flex align-items-center gap-3 mb-4 mb-lg-5">
            <div class="salon-mark" aria-hidden="true">S</div>
            <div>
                <p class="eyebrow mb-1">Salon &amp; beauty studio</p>
                <h1 class="page-title mb-1">Reservasi Salon</h1>
                <p class="page-subtitle mb-0">Atur jadwal perawatan Anda dengan mudah.</p>
            </div>
        </header>

        @if (session('success'))
            <div class="alert alert-success mb-4" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-4" role="alert">
                <p class="fw-semibold mb-1">Periksa kembali data reservasi:</p>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="row g-3 mb-4" aria-label="Ringkasan reservasi">
            <div class="col-12 col-sm-4">
                <div class="summary-card">
                    <div class="summary-label">Total reservasi</div>
                    <div class="summary-value">{{ $reservationSummary['total'] }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="summary-card">
                    <div class="summary-label">Reservasi hari ini</div>
                    <div class="summary-value">{{ $reservationSummary['today'] }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="summary-card">
                    <div class="summary-label">Terkonfirmasi</div>
                    <div class="summary-value">{{ $reservationSummary['confirmed'] }}</div>
                </div>
            </div>
        </section>

        <section class="panel mb-4 mb-lg-5" aria-labelledby="booking-title">
            <div class="panel-heading">
                <p class="eyebrow mb-1">Buat jadwal</p>
                <h2 class="section-title" id="booking-title">Informasi Reservasi</h2>
                <p class="section-caption mb-0 mt-1">Lengkapi detail berikut untuk mengatur kunjungan Anda.</p>
            </div>
            <div class="panel-body">
                <form method="POST" action="{{ route('reservations.store') }}" class="row g-3">
                    @csrf
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="customer_name">Nama</label>
                        <input class="form-control" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" autocomplete="name" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="customer_phone">Telepon</label>
                        <input class="form-control" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" type="tel" inputmode="tel" autocomplete="tel" maxlength="25" pattern="\+?[0-9][0-9\s().-]*" aria-describedby="customer-phone-help" required>
                        <div class="form-text" id="customer-phone-help">Masukkan 8–15 digit; tanda +, spasi, tanda kurung, dan tanda hubung diperbolehkan.</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="stylist_id">Stylist / Kapster</label>
                        <select class="form-select" id="stylist_id" name="stylist_id" required>
                            <option value="">Pilih stylist / kapster</option>
                            <option value="any" @selected(old('stylist_id') === 'any')>Bebas / Tersedia Saja</option>
                            @foreach ($stylists as $stylist)
                                <option value="{{ $stylist->id }}" @selected(old('stylist_id') == $stylist->id)>{{ $stylist->role ?: $stylist->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="treatment_id">Layanan Perawatan</label>
                        <select class="form-select" id="treatment_id" name="treatment_id" required>
                            <option value="">Pilih layanan perawatan</option>
                            @foreach ($treatments as $treatment)
                                <option value="{{ $treatment->id }}" data-price="{{ $treatment->price }}" data-extra-fee="{{ $treatment->extra_fee }}" data-service-type="{{ $treatment->service_type }}" @selected(old('treatment_id') == $treatment->id)>{{ $treatment->name }} — Rp {{ number_format((int) $treatment->price, 0, ',', '.') }} ({{ $treatment->duration_minutes }} menit)@if ($treatment->extra_fee > 0) + biaya pewarna Rp {{ number_format((int) $treatment->extra_fee, 0, ',', '.') }}@endif</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="hair_product_id">Produk Rambut</label>
                        <select class="form-select" id="hair_product_id" name="hair_product_id">
                            <option value="">Tanpa produk</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->price }}" @selected(old('hair_product_id') == $product->id)>{{ $product->name }} — Rp {{ number_format((int) $product->price, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="reservation_date">Tanggal</label>
                        <input class="form-control" id="reservation_date" type="date" name="reservation_date" value="{{ old('reservation_date') }}" min="{{ now()->toDateString() }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="time_slot">Jam</label>
                        <select class="form-select" id="time_slot" name="time_slot" required>
                            <option value="">Pilih jam</option>
                            @foreach ($timeSlots as $slot)
                                <option value="{{ $slot }}" @selected(old('time_slot') === $slot)>{{ $slot }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="membership_tier">Loyalitas / Member</label>
                        <select class="form-select" id="membership_tier" name="membership_tier" required>
                            <option value="regular" @selected(old('membership_tier', 'regular') === 'regular')>Non-Member / Reguler</option>
                            <option value="silver" @selected(old('membership_tier') === 'silver')>Member Silver</option>
                            <option value="gold" @selected(old('membership_tier') === 'gold')>Member Gold / VIP</option>
                        </select>
                        <input type="hidden" name="is_member" value="0">
                    </div>
                    <div class="col-12">
                        <div class="member-option justify-content-between" aria-live="polite">
                            <span>Estimasi total biaya</span>
                            <strong id="booking-estimate">Pilih layanan perawatan</strong>
                        </div>
                    </div>
                    <div class="col-12 pt-1">
                        <button class="btn btn-rose w-100" type="submit">Simpan Reservasi</button>
                    </div>
                </form>
            </div>
        </section>

        <section class="panel" aria-labelledby="reservation-list-title">
            <div class="panel-heading d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <p class="eyebrow mb-1">Jadwal salon</p>
                    <h2 class="section-title" id="reservation-list-title">Daftar Reservasi</h2>
                </div>
                <span class="badge rounded-pill text-bg-light border">{{ $reservations->total() }} reservasi</span>
            </div>
            <form method="GET" action="{{ route('reservations.index') }}" class="row g-2 p-3 border-bottom">
                <div class="col-12 col-md">
                    <label class="visually-hidden" for="reservation-search">Cari nama atau telepon pelanggan</label>
                    <input class="form-control" id="reservation-search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama atau telepon pelanggan">
                </div>
                <div class="col-12 col-md-auto">
                    <label class="visually-hidden" for="reservation-date-filter">Filter tanggal reservasi</label>
                    <input class="form-control" id="reservation-date-filter" type="date" name="date" value="{{ $filters['date'] ?? '' }}">
                </div>
                <div class="col-12 col-md-auto">
                    <label class="visually-hidden" for="reservation-status-filter">Filter status</label>
                    <select class="form-select" id="reservation-status-filter" name="status">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Reservation::STATUSES as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-auto">
                    <label class="visually-hidden" for="reservation-stylist-filter">Filter stylist</label>
                    <select class="form-select" id="reservation-stylist-filter" name="stylist">
                        <option value="">Semua stylist</option>
                        @foreach ($filterStylists as $stylist)
                            <option value="{{ $stylist->id }}" @selected((string) ($filters['stylist'] ?? '') === (string) $stylist->id)>{{ $stylist->role ?: $stylist->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-auto">
                    <label class="visually-hidden" for="reservation-treatment-filter">Filter treatment</label>
                    <select class="form-select" id="reservation-treatment-filter" name="treatment">
                        <option value="">Semua treatment</option>
                        @foreach ($treatments as $treatment)
                            <option value="{{ $treatment->id }}" @selected((string) ($filters['treatment'] ?? '') === (string) $treatment->id)>{{ $treatment->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-rose px-4" type="submit">Cari</button>
                </div>
                <div class="col-auto">
                    <a class="btn btn-outline-secondary h-100 d-flex align-items-center" href="{{ route('reservations.index') }}">Atur Ulang</a>
                </div>
            </form>
            <div class="table-wrap">
                <table class="table reservation-table mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Pelanggan</th>
                            <th scope="col">Stylist</th>
                            <th scope="col">Treatment</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Jam</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($reservations as $reservation)
                        @php
                            $statusClass = [
                                'confirmed' => 'status-confirmed',
                                'pending' => 'status-pending',
                                'completed' => 'status-completed',
                                'cancelled' => 'status-cancelled',
                            ][$reservation->status] ?? 'status-default';
                        @endphp
                        <tr>
                            <td><span class="customer-name">{{ $reservation->customer_name }}</span></td>
                            <td>{{ $reservation->stylist->name ?? '-' }}</td>
                            <td>{{ $reservation->treatment->name ?? '-' }}</td>
                            <td>{{ $reservation->reservation_date }}</td>
                            <td>{{ $reservation->time_slot }}</td>
                            <td><span class="status-badge {{ $statusClass }}">{{ ucfirst($reservation->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td class="empty-state" colspan="6">Belum ada reservasi. Reservasi baru akan tampil di sini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($reservations->hasPages())
                <div class="border-top p-3">
                    {{ $reservations->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </section>
    </main>
    <script>
        const treatmentSelect = document.getElementById('treatment_id');
        const productSelect = document.getElementById('hair_product_id');
        const membershipSelect = document.getElementById('membership_tier');
        const estimate = document.getElementById('booking-estimate');
        const rupiah = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        });

        function updateBookingEstimate() {
            const treatment = treatmentSelect.selectedOptions[0];
            if (!treatment.value) {
                estimate.textContent = 'Pilih layanan perawatan';
                return;
            }

            let total = Number(treatment.dataset.price);
            if (treatment.dataset.serviceType === 'coloring') {
                total += Number(treatment.dataset.extraFee);
            }
            if (membershipSelect.value !== 'regular') {
                total = Math.round(total * 0.9);
            }
            total += Number(productSelect.selectedOptions[0].dataset.price || 0);
            estimate.textContent = rupiah.format(total);
        }

        treatmentSelect.addEventListener('change', updateBookingEstimate);
        productSelect.addEventListener('change', updateBookingEstimate);
        membershipSelect.addEventListener('change', updateBookingEstimate);
        updateBookingEstimate();
    </script>
</body>
</html>
