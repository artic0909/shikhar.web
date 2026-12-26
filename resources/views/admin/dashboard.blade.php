@extends('admin.layouts.app')

@section('title', 'Dashboard | Tibet Admin')

@push('styles')
    <style>
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }
        .kpi-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #f3f4f6;
            color: #4b5563;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }
        .kpi-label {
            font-size: 11px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .kpi-value {
            font-size: 22px;
            font-weight: 700;
            color: #111827;
            margin: 2px 0;
        }
        .kpi-delta-up { font-size: 12px; color: #059669; font-weight: 500; }
        .kpi-delta-down { font-size: 12px; color: #dc2626; font-weight: 500; }

        .mid-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 16px;
            margin-bottom: 20px;
        }
        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .card-head h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
            color: #111827;
        }
        .range-tabs {
            display: inline-flex;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }
        .range-tabs button {
            border: none;
            background: #ffffff;
            color: #4b5563;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 10px;
            cursor: pointer;
        }
        .range-tabs button.active {
            background: #2563eb;
            color: #ffffff;
        }
        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .activity-item:last-child { border-bottom: none; }
        .activity-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #f3f4f6;
            color: #4b5563;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }
        .activity-title {
            font-size: 13px;
            font-weight: 600;
            color: #111827;
        }
        .activity-meta {
            font-size: 12px;
            color: #6b7280;
            margin-top: 2px;
        }
        @media (max-width: 1199.98px) {
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
            .mid-grid, .bottom-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 575.98px) {
            .kpi-grid { grid-template-columns: 1fr; }
        }
    </style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Dashboard</h1>
            <p>Last 30 days &bull; updated just now</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.tours') }}" class="btn-primary-metis">
                <i class="fa fa-plus"></i> New Item
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn-outline-metis" title="Refresh"><i class="fa fa-refresh"></i></a>
            <a href="{{ route('admin.tours') }}" class="btn-outline-metis" title="Export"><i class="fa fa-download"></i></a>
            <a href="{{ route('admin.settings') }}" class="btn-outline-metis" title="Settings"><i class="fa fa-cog"></i></a>
        </div>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-icon"><i class="fa fa-compass"></i></div>
            <div>
                <div class="kpi-label">Total Tours</div>
                <div class="kpi-value">{{ $totalTours }}</div>
                <div class="kpi-delta-up">&uarr; +12.5%</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="fa fa-line-chart"></i></div>
            <div>
                <div class="kpi-label">Trip Themes</div>
                <div class="kpi-value">{{ $totalThemes }}</div>
                <div class="kpi-delta-up">&uarr; +8.2%</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="fa fa-map-marker"></i></div>
            <div>
                <div class="kpi-label">Destinations</div>
                <div class="kpi-value">{{ $totalDestinations }}</div>
                <div class="kpi-delta-up">&uarr; +4.0%</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="fa fa-clock-o"></i></div>
            <div>
                <div class="kpi-label">Avg. Response</div>
                <div class="kpi-value">2.3s</div>
                <div class="kpi-delta-up">&uarr; +5.4%</div>
            </div>
        </div>
    </div>

    <div class="mid-grid">
        <div class="metis-card">
            <div class="card-head">
                <h2>Bookings &amp; Enquiries Overview</h2>
                <div class="range-tabs">
                    <button type="button" class="active">7D</button>
                    <button type="button">30D</button>
                    <button type="button">90D</button>
                    <button type="button">1Y</button>
                </div>
            </div>
            <div style="height: 270px;">
                <canvas id="overviewChart"></canvas>
            </div>
        </div>

        <div class="metis-card">
            <div class="card-head">
                <h2>Recent Activity</h2>
            </div>
            <div class="activity-item">
                <div class="activity-icon"><i class="fa fa-user-plus"></i></div>
                <div>
                    <div class="activity-title">New enquiry received</div>
                    <div class="activity-meta">Mount Kailash Kora &bull; 2 minutes ago</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon"><i class="fa fa-check-square-o"></i></div>
                <div>
                    <div class="activity-title">Tibet Travel Permit approved</div>
                    <div class="activity-meta">Lhasa &ndash; Everest Group &bull; 15 minutes ago</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon"><i class="fa fa-sign-in"></i></div>
                <div>
                    <div class="activity-title">Admin sign-in</div>
                    <div class="activity-meta">{{ auth()->user()->email }} &bull; Just now</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon"><i class="fa fa-file-text-o"></i></div>
                <div>
                    <div class="activity-title">{{ $totalTours }} tour dossiers synced</div>
                    <div class="activity-meta">10 Trip Themes active &bull; Today</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon"><i class="fa fa-star-o"></i></div>
                <div>
                    <div class="activity-title">New Tripadvisor review</div>
                    <div class="activity-meta">5.0 rating &bull; Nyingchi Forest Trails</div>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-grid">
        <div class="metis-card">
            <div class="card-head">
                <h2>Packages by Trip Theme</h2>
            </div>
            <div style="height: 240px;">
                <canvas id="themeBarChart"></canvas>
            </div>
        </div>

        <div class="metis-card">
            <div class="card-head">
                <h2>Tour Category Distribution</h2>
            </div>
            <div style="height: 240px;">
                <canvas id="distributionChart"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('overviewChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Bookings',
                    data: [26, 23, 58, 12, 24, 19, 53, 46, 50, 30, 51, 53],
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.10)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 0
                }, {
                    label: 'Enquiries',
                    data: [20, 23, 12, 20, 9, 11, 18, 15, 7, 11, 15, 16],
                    borderColor: '#0d9488',
                    backgroundColor: 'rgba(13, 148, 136, 0.06)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' } }
                }
            }
        });

        @php
            $themeLabels = collect($themes)->take(7)->pluck('title')->values()->all();
            $themeCounts = collect($themes)->take(7)->pluck('tour_count')->values()->all();
        @endphp

        new Chart(document.getElementById('themeBarChart'), {
            type: 'bar',
            data: {
                labels: @json($themeLabels),
                datasets: [{
                    label: 'Tours',
                    data: @json($themeCounts),
                    backgroundColor: '#2563eb',
                    borderRadius: 6,
                    barPercentage: 0.55
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' } }
                }
            }
        });

        new Chart(document.getElementById('distributionChart'), {
            type: 'doughnut',
            data: {
                labels: ['Culture & Heritage', 'Trekking', 'Festivals & Photo', 'Train & G318', 'Cycling & NRI'],
                datasets: [{
                    data: [21, 17, 18, 10, 12],
                    backgroundColor: ['#16a34a', '#2563eb', '#0284c7', '#d97706', '#dc2626'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: { legend: { position: 'right' } }
            }
        });

        document.querySelectorAll('.range-tabs button').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.range-tabs button').forEach(function(b) { b.classList.remove('active'); });
                this.classList.add('active');
            });
        });
    </script>
@endpush
