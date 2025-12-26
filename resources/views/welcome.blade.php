@extends('AdminPanel.app')

@section('content')
    <div class="container-fluid px-4 py-5">
        <!-- Dashboard Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0 text-gray-800">{{ __('lang.dashboard') }}</h2>
            <div class="text-muted">{{ now()->format('l, F j, Y') }}</div>
        </div>
        <!-- Summary Cards Row -->
        <div class="row g-4 mb-5">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary bg-gradient text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fs-4 fw-bold">{{ $active_Clients }}</div>
                                <div>{{ __('lang.active_clients') }}</div>
                            </div>
                            <i class="fas fa-users fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success bg-gradient text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fs-4 fw-bold">{{ $courses }}</div>
                                <div>{{ __('lang.courses') }}</div>
                            </div>
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning bg-gradient text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fs-4 fw-bold">{{ $researches }}</div>
                                <div>{{ __('lang.researches') }}</div>
                            </div>
                            <i class="fas fa-microscope"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-info bg-gradient text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fs-4 fw-bold">{{ $users }}</div>
                                <div>{{ __('lang.users') }}</div>
                            </div>
                            <i class="fas fa-user-circle fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0 text-dark">{{ __('lang.client_statistics') }}</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="clientChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0 text-dark">{{ __('lang.general_statistics') }}</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="generalStatsChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart.js Global Configuration
            Chart.defaults.font.family = "'Poppins', 'Helvetica', 'sans-serif'";
            Chart.defaults.font.size = 13;
            Chart.defaults.plugins.legend.position = 'bottom';

            // First Chart: Client Stats
            const clientCtx = document.getElementById('clientChart').getContext('2d');
            new Chart(clientCtx, {
                type: 'doughnut',
                data: {
                    labels: ['{{ __('lang.active_clients') }}', '{{ __('lang.inactive_clients') }}',
                        '{{ __('lang.total_clients') }}'
                    ],
                    datasets: [{
                        data: [{{ $active_Clients }}, {{ $inactive_Clients }},
                            {{ $Clients }}
                        ],
                        backgroundColor: ['#0d6efd', '#dc3545', '#0dcaf0'],
                        borderColor: 'white',
                        borderWidth: 2,
                        borderRadius: 5,
                        spacing: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        }
                    },
                    animation: {
                        animateScale: true,
                        animateRotate: true
                    }
                }
            });

            // Second Chart: General Stats
            const generalCtx = document.getElementById('generalStatsChart').getContext('2d');
            new Chart(generalCtx, {
                type: 'bar',
                data: {
                    labels: ['{{ __('lang.articles') }}', '{{ __('lang.researches') }}',
                        '{{ __('lang.consultations') }}',
                        '{{ __('lang.offers') }}', '{{ __('lang.countries') }}',
                        '{{ __('lang.cities') }}', '{{ __('lang.users') }}'
                    ],
                    datasets: [{
                        label: '{{ __('lang.total_count') }}',
                        data: [{{ $articles }}, {{ $researches }}, {{ $consultations }},
                            {{ $offers }}, {{ $countries }}, {{ $cities }},
                            {{ $users }}
                        ],
                        backgroundColor: [
                            'rgba(13, 110, 253, 0.7)', // Primary
                            'rgba(25, 135, 84, 0.7)', // Success
                            'rgba(255, 193, 7, 0.7)', // Warning
                            'rgba(220, 53, 69, 0.7)', // Danger
                            'rgba(13, 202, 240, 0.7)', // Info
                            'rgba(108, 117, 125, 0.7)', // Secondary
                            'rgba(102, 16, 242, 0.7)' // Purple
                        ],
                        borderColor: 'white',
                        borderWidth: 2,
                        borderRadius: 8,
                        maxBarThickness: 50
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                drawBorder: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeOutQuart'
                    }
                }
            });
        });
    </script>
@endsection
