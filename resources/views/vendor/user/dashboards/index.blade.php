@extends('vendor.user.layouts.vertical', ['title' => 'Dashboard'])

@section('content')

<div class="container-fluid py-4">
    <h2 class="mb-4 fw-bold text-primary">Dashboard</h2>

    <div class="row">
        <!-- Total Bookings -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 rounded-xl">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title text-muted">Total Bookings</h5>
                        <h3 class="fw-bold text-primary">{{ $totalBookings ?? 0 }}</h3>
                    </div>
                    <div class="icon-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                        <iconify-icon icon="mdi:calendar-check" width="32" height="32"></iconify-icon>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Hotels -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 rounded-xl">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title text-muted">Your Hotels</h5>
                        <h3 class="fw-bold text-success">{{ $totalHotels ?? 0 }}</h3>
                    </div>
                    <div class="icon-lg bg-success text-white rounded-circle d-flex align-items-center justify-content-center">
                        <iconify-icon icon="mdi:hotel" width="32" height="32"></iconify-icon>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Revenue -->
        <div class="card">
    <div class="card-body">
        <h5 class="card-title">Monthly Revenue</h5>
        <h4 class="card-text text-success fw-bold">
            ₹{{ number_format($monthlyRevenue ?? 0, 2) }}
        </h4>
        <p class="text-muted mb-0">Updated for {{ now()->format('F Y') }}</p>
    </div>
</div>

    </div>

    <!-- Chart Section -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-xl">
                <div class="card-body">
                    <h5 class="card-title mb-3">Booking Trends</h5>
                    <canvas id="bookingChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('bookingChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Bookings',
                data: [15, 22, 30, 25, 40, 35], // Static for now
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>
@endpush

@endsection
