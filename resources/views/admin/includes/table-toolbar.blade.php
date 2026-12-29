@php
    $action = $action ?? url()->current();
    $searchParam = $searchParam ?? 'search';
    $perPageParam = $perPageParam ?? 'per_page';
    $statusParam = $statusParam ?? 'status';
    $searchPlaceholder = $searchPlaceholder ?? 'Search...';
    $currentPerPage = strtolower((string) request($perPageParam, '10'));
    $bulkTarget = $bulkTarget ?? 'main-bulk-table';
    $resetUrl = $resetUrl ?? $action;
@endphp

<div class="metis-card tt-toolbar-card" style="margin-bottom: 16px;">
    <div class="tt-toolbar-row">
        <form method="GET" action="{{ $action }}" class="tt-toolbar-filters">
            @foreach($hiddenParams ?? [] as $hKey => $hVal)
                @if($hVal !== null && $hVal !== '')
                    <input type="hidden" name="{{ $hKey }}" value="{{ $hVal }}">
                @endif
            @endforeach

            <input type="text" name="{{ $searchParam }}" value="{{ request($searchParam) }}" placeholder="{{ $searchPlaceholder }}" class="form-control-metis tt-toolbar-search">

            @if(!empty($extraSelects))
                @foreach($extraSelects as $sel)
                    <select name="{{ $sel['name'] }}" class="form-control-metis tt-toolbar-select" onchange="this.form.submit()">
                        <option value="">{{ $sel['placeholder'] }}</option>
                        @foreach($sel['options'] as $optVal => $optLabel)
                            <option value="{{ $optVal }}" @selected((string) request($sel['name']) === (string) $optVal)>{{ $optLabel }}</option>
                        @endforeach
                    </select>
                @endforeach
            @endif

            @if($showStatusFilter ?? true)
                <select name="{{ $statusParam }}" class="form-control-metis tt-toolbar-select" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="active" @selected(request($statusParam) === 'active')>Active</option>
                    <option value="hidden" @selected(request($statusParam) === 'hidden')>Hidden</option>
                </select>
            @endif

            <select name="{{ $perPageParam }}" class="form-control-metis tt-toolbar-perpage" onchange="this.form.submit()" title="Rows per page">
                <option value="10" @selected($currentPerPage === '10')>10 / page</option>
                <option value="20" @selected($currentPerPage === '20')>20 / page</option>
                <option value="50" @selected($currentPerPage === '50')>50 / page</option>
                <option value="all" @selected($currentPerPage === 'all')>ALL</option>
            </select>

            <button type="submit" class="btn-primary-metis">Filter</button>
            <a href="{{ $resetUrl }}" class="btn-sm-metis">Reset</a>
        </form>

        @if(!empty($bulkRoute))
            <form method="POST" action="{{ $bulkRoute }}" class="tt-bulk-form" data-bulk-form="{{ $bulkTarget }}" onsubmit="return window.ttConfirmBulkDelete(this);">
                @csrf
                <div class="tt-bulk-hidden-ids"></div>
                <button type="submit" class="btn-sm-metis btn-sm-danger tt-bulk-delete-btn" disabled>
                    <i class="fa fa-trash"></i> Delete Selected (<span class="tt-bulk-count">0</span>)
                </button>
            </form>
        @endif
    </div>
</div>
