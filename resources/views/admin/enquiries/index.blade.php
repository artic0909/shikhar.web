@extends('admin.layouts.app')

@section('title', 'Enquiries | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>
                {{ $activeSource && isset($sources[$activeSource]) ? $sources[$activeSource] . ' Enquiries' : 'All Enquiries' }}
                ({{ $enquiries->total() }})
            </h1>
            <p>Track traveler enquiries separately by origin (Private Tour, Group Tour, Trip Theme, Destination, Quick Enquiry &amp; more)</p>
        </div>
    </div>

    <div class="metis-card" style="margin-bottom: 12px;">
        <div class="action-links" style="flex-wrap: wrap;">
            <a href="{{ route('admin.enquiries.index') }}" class="btn-sm-metis" style="{{ !$activeSource ? 'background:#2563eb;color:#fff;border-color:#2563eb;' : '' }}">
                All ({{ $sourceCounts['all'] ?? 0 }})
            </a>
            @foreach($sources as $sKey => $sLabel)
                <a href="{{ route('admin.enquiries.index', ['source' => $sKey]) }}" class="btn-sm-metis" style="{{ $activeSource === $sKey ? 'background:#2563eb;color:#fff;border-color:#2563eb;' : '' }}">
                    {{ $sLabel }} ({{ $sourceCounts[$sKey] ?? 0 }})
                </a>
            @endforeach
        </div>
    </div>

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.enquiries.index'),
        'resetUrl' => route('admin.enquiries.index', $activeSource ? ['source' => $activeSource] : []),
        'hiddenParams' => ['source' => $activeSource],
        'searchPlaceholder' => 'Search name, email, phone, origin, message...',
        'bulkRoute' => route('admin.enquiries.bulk-destroy'),
        'bulkTarget' => 'enquiries-table',
        'showStatusFilter' => false,
        'extraSelects' => [
            [
                'name' => 'status',
                'placeholder' => 'All Statuses',
                'options' => [
                    'new' => 'New',
                    'in_progress' => 'In Progress',
                    'confirmed' => 'Confirmed',
                    'closed' => 'Closed',
                ],
            ],
        ],
    ])

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table" data-bulk-table="enquiries-table">
            <thead>
                <tr>
                    <th class="tt-check-col"><input type="checkbox" class="tt-select-all"></th>
                    <th class="tt-index-col">#</th>
                    <th>Traveler</th>
                    <th>Contact</th>
                    <th>Source &amp; Origin</th>
                    <th>Selected Tour</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enquiries as $enq)
                    @php
                        $srcKey = $enq->source === 'quick' ? 'quick_enquiry' : ($enq->source === 'custom_tour' ? 'customise_tour' : $enq->source);
                        $srcLabel = $sources[$srcKey] ?? ucfirst(str_replace('_', ' ', (string) $enq->source));
                    @endphp
                    <tr>
                        <td class="tt-check-col"><input type="checkbox" class="tt-row-check" value="{{ $enq->id }}"></td>
                        <td class="tt-index-col">{{ ($enquiries->firstItem() ?? 1) + $loop->index }}</td>
                        <td><strong>{{ $enq->full_name }}</strong><br><span style="font-size: 12px; color: #6b7280;">{{ $enq->country }}</span></td>
                        <td>{{ $enq->email }}<br><span style="font-size: 12px; color: #6b7280;">{{ $enq->phone }}</span></td>
                        <td>
                            <span class="pill-badge pill-blue">{{ $srcLabel }}</span>
                            @if($enq->origin_detail)
                                <div style="font-size: 11.5px; color: #4b5563; margin-top: 4px;">{{ $enq->origin_detail }}</div>
                            @endif
                        </td>
                        <td>
                            @if($enq->tour)
                                <strong>{{ $enq->tour->code }}</strong><br>
                                <span style="font-size: 12px; color: #6b7280;">{{ $enq->tour->short_title }}</span>
                            @else
                                <span style="color: #9ca3af;">General</span>
                            @endif
                        </td>
                        <td style="max-width: 260px;">{{ $enq->message }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.enquiries.status', $enq) }}">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="form-control-metis" style="padding: 4px 8px; font-size: 12px;">
                                    @foreach(['new', 'in_progress', 'confirmed', 'closed'] as $st)
                                        <option value="{{ $st }}" @selected($enq->status === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td>
                            <div class="action-links">
                                @php
                                    $enqPayload = [
                                        'full_name' => $enq->full_name,
                                        'country' => $enq->country ?: '—',
                                        'email' => $enq->email,
                                        'phone' => $enq->phone ?: '—',
                                        'source_label' => $srcLabel,
                                        'origin_detail' => $enq->origin_detail ?: '—',
                                        'tour' => $enq->tour ? ($enq->tour->code . ' — ' . $enq->tour->title) : 'General Enquiry',
                                        'travel_dates' => $enq->travel_dates ?: '—',
                                        'group_size' => $enq->group_size ?: '—',
                                        'status' => ucfirst(str_replace('_', ' ', (string) $enq->status)),
                                        'submitted_at' => $enq->created_at?->format('M d, Y h:i A') ?? '—',
                                        'message' => $enq->message,
                                    ];
                                @endphp
                                <button type="button" class="btn-sm-metis tt-view-enq-btn" title="View Details" data-enq='@json($enqPayload)'>
                                    <i class="fa fa-eye"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.enquiries.destroy', $enq) }}" data-confirm="Delete this enquiry? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm-metis btn-sm-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align: center; color: #6b7280; padding: 24px;">No enquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $enquiries->links('admin.includes.pagination') }}
    </div>

    {{-- Enquiry Detail View Modal --}}
    <div class="tt-confirm-backdrop" id="ttEnqModalBackdrop" role="dialog" aria-modal="true" aria-labelledby="ttEnqModalTitle">
        <div class="tt-confirm-modal" style="max-width: 580px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;">
                <div>
                    <h3 class="tt-confirm-title" id="ttEnqModalTitle" style="margin: 0;">Enquiry Details</h3>
                    <div id="enqModalDate" style="font-size: 12px; color: #6b7280; margin-top: 2px;"></div>
                </div>
                <button type="button" class="btn-sm-metis" id="ttEnqModalCloseX" aria-label="Close">&times;</button>
            </div>

            <div class="form-grid" style="gap: 12px; margin-bottom: 14px;">
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Traveler</div>
                    <div id="enqModalName" style="font-weight: 600; color: #111827; margin-top: 2px;"></div>
                    <div id="enqModalCountry" style="font-size: 12.5px; color: #6b7280;"></div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Contact</div>
                    <div id="enqModalEmail" style="font-size: 13px; margin-top: 2px;"></div>
                    <div id="enqModalPhone" style="font-size: 12.5px; color: #4b5563;"></div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Source &amp; Origin</div>
                    <div style="margin-top: 4px;"><span id="enqModalSource" class="pill-badge pill-blue"></span></div>
                    <div id="enqModalOrigin" style="font-size: 12.5px; color: #4b5563; margin-top: 4px;"></div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Selected Tour</div>
                    <div id="enqModalTour" style="font-weight: 600; font-size: 13px; color: #111827; margin-top: 2px;"></div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Travel Dates / Month</div>
                    <div id="enqModalDates" style="font-size: 13px; color: #111827; margin-top: 2px;"></div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Group Size &amp; Status</div>
                    <div style="font-size: 13px; color: #111827; margin-top: 2px;">
                        <span id="enqModalGroup"></span> &bull; <strong id="enqModalStatus"></strong>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 18px;">
                <div style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; margin-bottom: 6px;">Message</div>
                <div id="enqModalMessage" style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; font-size: 13.5px; line-height: 1.6; color: #1f2937; white-space: pre-wrap; max-height: 220px; overflow-y: auto;"></div>
            </div>

            <div class="tt-confirm-actions">
                <button type="button" class="tt-confirm-cancel" id="ttEnqModalCloseBtn">Close</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var backdrop = document.getElementById('ttEnqModalBackdrop');
        var closeBtn = document.getElementById('ttEnqModalCloseBtn');
        var closeX = document.getElementById('ttEnqModalCloseX');
        if (!backdrop) return;

        function closeModal() {
            backdrop.classList.remove('is-open');
        }

        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.tt-view-enq-btn');
            if (!btn) return;
            var data = {};
            try { data = JSON.parse(btn.getAttribute('data-enq') || '{}'); } catch (err) {}

            document.getElementById('enqModalName').textContent = data.full_name || '—';
            document.getElementById('enqModalCountry').textContent = data.country || '—';
            document.getElementById('enqModalEmail').innerHTML = data.email
                ? '<a href="mailto:' + data.email.replace(/"/g, '&quot;') + '" style="color:#2563eb;text-decoration:none;">' + data.email.replace(/</g, '&lt;') + '</a>'
                : '—';
            document.getElementById('enqModalPhone').textContent = data.phone || '—';
            document.getElementById('enqModalSource').textContent = data.source_label || '—';
            document.getElementById('enqModalOrigin').textContent = data.origin_detail || '—';
            document.getElementById('enqModalTour').textContent = data.tour || 'General Enquiry';
            document.getElementById('enqModalDates').textContent = data.travel_dates || '—';
            document.getElementById('enqModalGroup').textContent = data.group_size || '—';
            document.getElementById('enqModalStatus').textContent = data.status || 'New';
            document.getElementById('enqModalDate').textContent = 'Submitted: ' + (data.submitted_at || '—');
            document.getElementById('enqModalMessage').textContent = data.message || '';

            backdrop.classList.add('is-open');
        });

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (closeX) closeX.addEventListener('click', closeModal);
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) closeModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && backdrop.classList.contains('is-open')) closeModal();
        });
    });
</script>
@endpush
