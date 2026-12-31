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
            <p>Database connected &bull; {{ $totalTours }} tours across {{ $totalThemes }} themes</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.tours.create') }}" class="btn-primary-metis">
                <i class="fa fa-plus"></i> New Tour
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn-outline-metis" title="Refresh"><i class="fa fa-refresh"></i></a>
            <a href="{{ route('admin.tours.index') }}" class="btn-outline-metis" title="All Tours"><i class="fa fa-cube"></i></a>
            <a href="{{ route('admin.settings') }}" class="btn-outline-metis" title="Settings"><i class="fa fa-cog"></i></a>
        </div>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-icon"><i class="fa fa-cube"></i></div>
            <div>
                <div class="kpi-label">Total Tours</div>
                <div class="kpi-value">{{ $totalTours }}</div>
                <div class="kpi-delta-up">{{ $activeToursCount }} Active &bull; {{ $totalCollections }} Collections</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="fa fa-line-chart"></i></div>
            <div>
                <div class="kpi-label">Trip Themes</div>
                <div class="kpi-value">{{ $totalThemes }}</div>
                <div class="kpi-delta-up">{{ $totalDestinations }} Destinations &bull; {{ $totalSubscribers }} Subscribers</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="fa fa-comment-o"></i></div>
            <div>
                <div class="kpi-label">Enquiries</div>
                <div class="kpi-value">{{ $totalEnquiries }}</div>
                <div class="kpi-delta-up">{{ $newEnquiriesCount }} New &bull; {{ $confirmedEnquiriesCount }} Confirmed</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="fa fa-star-o"></i></div>
            <div>
                <div class="kpi-label">Testimonials</div>
                <div class="kpi-value">{{ $totalTestimonials }}</div>
                <div class="kpi-delta-up">{{ $totalSlides }} Slides &bull; {{ $totalPartners }} Partners</div>
            </div>
        </div>
    </div>

    <div class="mid-grid">
        <div class="metis-card">
            <div class="card-head">
                <h2>Bookings &amp; Enquiries Overview</h2>
                <div class="range-tabs" id="overviewRangeTabs">
                    <button type="button" class="active" data-range="7D">7D</button>
                    <button type="button" data-range="30D">30D</button>
                    <button type="button" data-range="90D">90D</button>
                    <button type="button" data-range="1Y">1Y</button>
                </div>
            </div>
            <div style="height: 270px;">
                <canvas id="overviewChart"></canvas>
            </div>
        </div>

        <div class="metis-card">
            <div class="card-head">
                <h2>Recent Enquiries</h2>
                <a href="{{ route('admin.enquiries.index') }}" style="font-size: 12.5px; color: #2563eb; text-decoration: none;">View All</a>
            </div>
            @forelse($recentEnquiries as $enq)
                <div class="activity-item">
                    <div class="activity-icon"><i class="fa fa-envelope-o"></i></div>
                    <div>
                        <div class="activity-title">{{ $enq->full_name }} ({{ ucfirst(str_replace('_', ' ', $enq->status)) }})</div>
                        <div class="activity-meta">{{ $enq->tour?->short_title ?? $enq->source }} &bull; {{ $enq->country ?? 'International' }}</div>
                    </div>
                </div>
            @empty
                <p style="color: #6b7280; font-size: 13px;">No enquiries yet.</p>
            @endforelse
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
                <h2>Content Overview</h2>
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
        var chartRanges = @json($chartRanges);
        var initialRange = chartRanges['7D'] || { labels: [], enquiries: [], confirmed: [] };

        var overviewChart = new Chart(document.getElementById('overviewChart'), {
            type: 'line',
            data: {
                labels: initialRange.labels,
                datasets: [{
                    label: 'Confirmed Bookings',
                    data: initialRange.confirmed,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.10)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                    pointRadius: 3
                }, {
                    label: 'Total Enquiries',
                    data: initialRange.enquiries,
                    borderColor: '#0d9488',
                    backgroundColor: 'rgba(13, 148, 136, 0.06)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'top' } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } }
                }
            }
        });

        document.querySelectorAll('#overviewRangeTabs button').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var key = this.getAttribute('data-range');
                var series = chartRanges[key];
                if (!series) return;

                document.querySelectorAll('#overviewRangeTabs button').forEach(function(b) {
                    b.classList.remove('active');
                });
                this.classList.add('active');

                overviewChart.data.labels = series.labels;
                overviewChart.data.datasets[0].data = series.confirmed;
                overviewChart.data.datasets[1].data = series.enquiries;
                overviewChart.update();
            });
        });

        @php
            $themeLabels = $themes->take(10)->pluck('title')->values()->all();
            $themeCounts = $themes->take(10)->pluck('tours_count')->values()->all();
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
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } }
                }
            }
        });

        new Chart(document.getElementById('distributionChart'), {
            type: 'doughnut',
            data: {
                labels: ['Tours', 'Themes', 'Destinations', 'Testimonials', 'Partners', 'Subscribers'],
                datasets: [{
                    data: [{{ $totalTours }}, {{ $totalThemes }}, {{ $totalDestinations }}, {{ $totalTestimonials }}, {{ $totalPartners }}, {{ $totalSubscribers }}],
                    backgroundColor: ['#2563eb', '#16a34a', '#0284c7', '#d97706', '#dc2626', '#7c3aed'],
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
    </script>
@endpush
