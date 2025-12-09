@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h3 class="mb-3">Dashboard</h3>
    <p class="text-muted mb-4">Welcome, {{ $user->name ?? 'User' }}.</p>

    {{-- STAT CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="fw-semibold text-muted mb-1">Total Requests</div>
                    <div class="fs-3 fw-bold">{{ $stats['total'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="fw-semibold text-muted mb-1">Pending</div>
                    <div class="fs-3 fw-bold text-warning">{{ $stats['pending'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="fw-semibold text-muted mb-1">Approved</div>
                    <div class="fs-3 fw-bold text-success">{{ $stats['approved'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="fw-semibold text-muted mb-1">Rejected</div>
                    <div class="fs-3 fw-bold text-danger">{{ $stats['rejected'] ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- CHART + QUICK LINKS --}}
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Travel Requests Overview</h5>
                </div>
                <div class="card-body">
                    <canvas id="travelOverviewChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('travel-requests.create') }}" class="btn btn-primary w-100 mb-2">
                        New Travel Request
                    </a>
                    <a href="{{ route('travel-requests.index') }}" class="btn btn-outline-secondary w-100">
                        View All Requests
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- Chart.js via CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('travelOverviewChart');
            if (!canvas) return;

            const ctx = canvas.getContext('2d');

            // Pakai data dari controller, tapi kasih default kalau tidak ada
            const chartConfig = @json($chartConfig ?? [
                'labels' => [],
                'datasets' => [],
            ]);

            new Chart(ctx, {
                type: 'bar',
                data: chartConfig,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        title: {
                            display: true,
                            text: 'Travel Requests Overview (per Month)',
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
