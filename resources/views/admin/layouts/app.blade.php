<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard | Tibet Trekking Tour')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.7/quill.snow.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc;
            color: #111827;
            font-size: 14px;
        }
        .admin-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }
        /* Sidebar (Metis Style) */
        .admin-sidebar {
            width: 244px;
            flex-shrink: 0;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease;
            z-index: 40;
        }
        .admin-sidebar.collapsed {
            margin-left: -244px;
        }
        .sidebar-brand {
            height: 60px;
            padding: 0 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #f1f5f9;
        }
        .brand-left {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #111827;
            font-weight: 700;
            font-size: 16px;
        }
        .brand-badge {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            background: #2563eb;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
        }
        .sidebar-toggle-btn {
            background: transparent;
            border: none;
            color: #6b7280;
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
            font-size: 15px;
        }
        .sidebar-toggle-btn:hover {
            background: #f3f4f6;
            color: #111827;
        }
        .sidebar-nav {
            padding: 14px 12px;
            flex: 1;
            overflow-y: auto;
        }
        .nav-section-label {
            font-size: 11px;
            font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 16px 12px 6px;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            border-radius: 8px;
            color: #4b5563;
            text-decoration: none;
            font-weight: 500;
            font-size: 13.5px;
            margin-bottom: 2px;
            transition: background 0.15s, color 0.15s;
        }
        .sidebar-link:hover {
            background: #f9fafb;
            color: #111827;
        }
        .sidebar-link.active {
            background: #f3f4f6;
            color: #111827;
            font-weight: 600;
        }
        .sidebar-link-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-link-left i {
            width: 18px;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }
        .sidebar-link.active .sidebar-link-left i {
            color: #111827;
        }
        .pill-badge {
            font-size: 11px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 999px;
            line-height: 1.2;
        }
        .sidebar-group-toggle {
            width: 100%;
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
        }
        .sidebar-group-chevron {
            font-size: 12px;
            color: #9ca3af;
            transition: transform 0.18s ease;
        }
        .sidebar-group.is-open .sidebar-group-chevron {
            transform: rotate(180deg);
        }
        .sidebar-subnav {
            display: none;
            padding-left: 26px;
            margin-bottom: 4px;
        }
        .sidebar-group.is-open .sidebar-subnav {
            display: block;
        }
        .sidebar-sublink {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 7px 10px;
            border-radius: 7px;
            color: #4b5563;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 2px;
            transition: background 0.15s, color 0.15s;
        }
        .sidebar-sublink:hover {
            background: #f9fafb;
            color: #111827;
        }
        .sidebar-sublink.active {
            background: #eff6ff;
            color: #2563eb;
            font-weight: 600;
        }
        .pill-red { background: #ef4444; color: #ffffff; }
        .pill-green { background: #10b981; color: #ffffff; }
        .pill-blue { background: #2563eb; color: #ffffff; }
        .pill-muted { background: #f3f4f6; color: #374151; }

        /* Main Area */
        .admin-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .admin-topbar {
            height: 60px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .topbar-search {
            position: relative;
            width: 300px;
            max-width: 100%;
        }
        .topbar-search input {
            width: 100%;
            height: 36px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 0 36px 0 12px;
            font-size: 13px;
            color: #111827;
            outline: none;
        }
        .topbar-search input:focus {
            border-color: #2563eb;
            background: #ffffff;
        }
        .topbar-search i {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 13px;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid transparent;
            background: transparent;
            color: #4b5563;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            font-size: 14px;
            text-decoration: none;
        }
        .icon-btn:hover {
            background: #f3f4f6;
            color: #111827;
        }
        .notif-dot {
            position: absolute;
            top: 2px;
            right: 2px;
            background: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .user-menu {
            position: relative;
        }
        .user-trigger {
            display: flex;
            align-items: center;
            gap: 8px;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 8px;
            color: #111827;
            font-weight: 500;
            font-size: 13.5px;
        }
        .user-trigger:hover {
            background: #f3f4f6;
        }
        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #e5e7eb;
            color: #374151;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }
        .user-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 6px);
            width: 210px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
            padding: 6px;
            z-index: 50;
        }
        .user-dropdown.show {
            display: block;
        }
        .user-dropdown-header {
            padding: 8px 10px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 4px;
        }
        .user-dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 8px 10px;
            border: none;
            background: transparent;
            color: #374151;
            font-size: 13px;
            text-align: left;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }
        .user-dropdown-item:hover {
            background: #f3f4f6;
            color: #111827;
        }
        .admin-content {
            padding: 24px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }
        /* Shared Metis Cards & Tables */
        .page-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }
        .page-head h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }
        .page-head p {
            margin: 3px 0 0;
            font-size: 12.5px;
            color: #6b7280;
        }
        .head-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary-metis {
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-primary-metis:hover {
            background: #1d4ed8;
        }
        .btn-outline-metis {
            background: #ffffff;
            color: #374151;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-outline-metis:hover {
            background: #f9fafb;
        }
        .metis-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 18px 20px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }
        .metis-table {
            width: 100%;
            max-width: 100%;
            border-collapse: collapse;
        }
        .metis-table th {
            text-align: left;
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6b7280;
            padding: 10px 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        .metis-table td {
            padding: 10px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: #1f2937;
            overflow-wrap: anywhere;
            word-break: break-word;
            vertical-align: middle;
        }
        @media (max-width: 1280px) {
            .metis-table th,
            .metis-table td {
                padding: 8px 7px;
                font-size: 12.5px;
            }
        }
        .metis-table tr:last-child td {
            border-bottom: none;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        .form-field {
            margin-bottom: 14px;
        }
        .form-field.full {
            grid-column: 1 / -1;
        }
        .form-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .form-control-metis {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 13.5px;
            font-family: inherit;
            color: #111827;
            background: #ffffff;
        }
        .form-control-metis:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .alert-success-metis {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13.5px;
            font-weight: 500;
        }
        .alert-error-metis {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13.5px;
        }
        .action-links {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-sm-metis {
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            color: #374151;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-sm-metis:hover {
            background: #f3f4f6;
        }
        .btn-sm-danger {
            color: #dc2626;
            border-color: #fecaca;
            background: #fef2f2;
        }
        /* Metis Admin Pagination */
        .admin-pagination-wrap {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 16px;
            margin-top: 14px;
            border-top: 1px solid #f1f5f9;
        }
        .admin-pagination-info {
            font-size: 13px;
            color: #6b7280;
        }
        .admin-pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .admin-pagination li a,
        .admin-pagination li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            color: #374151;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .admin-pagination li a:hover {
            background: #f3f4f6;
            border-color: #d1d5db;
            color: #111827;
        }
        .admin-pagination li.active span {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }
        .admin-pagination li.disabled span {
            background: #f9fafb;
            color: #9ca3af;
            cursor: not-allowed;
        }
        .tt-toolbar-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .tt-toolbar-filters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            flex: 1 1 auto;
        }
        .tt-toolbar-search {
            max-width: 240px;
            min-width: 170px;
        }
        .tt-toolbar-select {
            max-width: 185px;
            width: auto;
        }
        .tt-toolbar-perpage {
            max-width: 118px;
            width: auto;
        }
        .tt-bulk-delete-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }
        .tt-check-col {
            width: 36px;
            text-align: center;
        }
        .tt-index-col {
            width: 52px;
            color: #6b7280;
            font-weight: 600;
        }
        /* Custom Confirm Modal */
        .tt-confirm-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 1200;
        }
        .tt-confirm-backdrop.is-open {
            display: flex;
        }
        .tt-confirm-modal {
            width: 100%;
            max-width: 410px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.18);
            animation: ttModalPop 0.16s ease-out;
        }
        @keyframes ttModalPop {
            from { opacity: 0; transform: scale(0.95) translateY(6px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .tt-confirm-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #fef2f2;
            color: #dc2626;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 14px;
        }
        .tt-confirm-title {
            margin: 0 0 6px;
            font-size: 17px;
            font-weight: 700;
            color: #111827;
        }
        .tt-confirm-msg {
            margin: 0 0 20px;
            font-size: 13.5px;
            line-height: 1.55;
            color: #6b7280;
        }
        .tt-confirm-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .tt-confirm-cancel {
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            color: #374151;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .tt-confirm-cancel:hover {
            background: #f3f4f6;
        }
        .tt-confirm-ok {
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid #dc2626;
            background: #dc2626;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .tt-confirm-ok:hover {
            background: #b91c1c;
        }
        /* Rich Text Editor (Quill Metis Theme) */
        .tt-quill-wrap .ql-toolbar.ql-snow {
            border: 1px solid #d1d5db;
            border-bottom: none;
            border-radius: 8px 8px 0 0;
            background: #f9fafb;
            font-family: inherit;
        }
        .tt-quill-wrap .ql-container.ql-snow {
            border: 1px solid #d1d5db;
            border-radius: 0 0 8px 8px;
            background: #ffffff;
            font-family: inherit;
            font-size: 13.5px;
            min-height: 130px;
        }
        .tt-quill-wrap .ql-editor {
            min-height: 130px;
            line-height: 1.6;
        }
        .tt-quill-wrap.tt-quill-sm .ql-container.ql-snow,
        .tt-quill-wrap.tt-quill-sm .ql-editor {
            min-height: 95px;
        }
        .tt-password-wrap {
            position: relative;
        }
        .tt-password-wrap .form-control-metis {
            padding-right: 38px;
        }
        .tt-password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        .tt-password-toggle:hover {
            color: #111827;
        }
        @media (max-width: 991.98px) {
            .form-grid { grid-template-columns: 1fr; }
            .page-head {
                flex-direction: column;
                align-items: flex-start;
            }
            .tt-toolbar-row,
            .tt-toolbar-filters,
            .tt-bulk-form {
                width: 100%;
            }
            .tt-toolbar-search,
            .tt-toolbar-select,
            .tt-toolbar-perpage,
            .tt-bulk-delete-btn {
                width: 100%;
                max-width: 100%;
            }
            .admin-pagination-wrap {
                justify-content: center;
                text-align: center;
            }
            .metis-table thead {
                display: none;
            }
            .metis-table,
            .metis-table tbody,
            .metis-table tr,
            .metis-table td {
                display: block;
                width: 100%;
            }
            .metis-table tr {
                border: 1px solid #e5e7eb;
                border-radius: 10px;
                padding: 8px 12px;
                margin-bottom: 12px;
                background: #ffffff;
            }
            .metis-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                padding: 8px 0;
                text-align: right;
                border-bottom: 1px solid #f1f5f9;
                max-width: 100% !important;
                word-break: break-word;
            }
            .metis-table td:last-child {
                border-bottom: none;
            }
            .metis-table td::before {
                content: attr(data-label);
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                color: #6b7280;
                text-align: left;
                flex: 0 0 auto;
            }
            .metis-table td.tt-check-col,
            .metis-table td.tt-index-col {
                width: 100%;
                text-align: right;
            }
            .metis-table td[colspan]::before {
                display: none;
            }
            .metis-table td[colspan] {
                justify-content: center;
                text-align: center;
            }
        }
        @media (max-width: 991.98px) {
            .admin-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                margin-left: -244px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            }
            .admin-sidebar.open-mobile {
                margin-left: 0;
            }
            .topbar-search {
                width: 180px;
            }
            .admin-content {
                padding: 16px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" class="brand-left">
                    <img src="{{ asset('logo.png') }}" alt="Tibet Trekking Tour" style="height: 36px; width: auto; object-fit: contain; display: block;">
                    <span>Tibet Trekking</span>
                </a>
                <button type="button" class="sidebar-toggle-btn" id="sidebarCloseBtn" title="Toggle Sidebar">
                    <i class="fa fa-bars"></i>
                </button>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="sidebar-link-left"><i class="fa fa-th-large"></i> Dashboard</span>
                </a>

                <a href="{{ route('admin.tours.index') }}" class="sidebar-link {{ request()->routeIs('admin.tours.*') ? 'active' : '' }}">
                    <span class="sidebar-link-left"><i class="fa fa-cube"></i> Tour Packages</span>
                    <span class="pill-badge pill-red">{{ $adminNavCounts['tours'] ?? 0 }}</span>
                </a>

                <a href="{{ route('admin.themes.index') }}" class="sidebar-link {{ request()->routeIs('admin.themes.*') ? 'active' : '' }}">
                    <span class="sidebar-link-left"><i class="fa fa-line-chart"></i> Trip Themes</span>
                    <span class="pill-badge pill-green">{{ $adminNavCounts['themes'] ?? 0 }}</span>
                </a>

                <a href="{{ route('admin.destinations.index') }}" class="sidebar-link {{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">
                    <span class="sidebar-link-left"><i class="fa fa-map-marker"></i> Destinations</span>
                    <span class="pill-badge pill-muted">{{ $adminNavCounts['destinations'] ?? 0 }}</span>
                </a>

                @php
                    $isCollectionsRoute = request()->routeIs('admin.collections.*');
                    $currentCollectionType = request()->query('group_type') ?? (isset($collection) && $collection instanceof \App\Models\TourCollection ? $collection->group_type : null);
                @endphp
                <div class="sidebar-group {{ $isCollectionsRoute ? 'is-open' : '' }}" data-sidebar-group>
                    <button type="button" class="sidebar-link sidebar-group-toggle {{ $isCollectionsRoute ? 'active' : '' }}" aria-expanded="{{ $isCollectionsRoute ? 'true' : 'false' }}">
                        <span class="sidebar-link-left"><i class="fa fa-compass"></i> Private &amp; Group</span>
                        <i class="fa fa-chevron-down sidebar-group-chevron"></i>
                    </button>
                    <div class="sidebar-subnav">
                        <a href="{{ route('admin.collections.index', ['group_type' => 'private']) }}" class="sidebar-sublink {{ $isCollectionsRoute && $currentCollectionType === 'private' ? 'active' : '' }}">
                            <span>Private Tours</span>
                            <span class="pill-badge pill-muted">{{ $adminNavCounts['private_tours'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('admin.collections.index', ['group_type' => 'group']) }}" class="sidebar-sublink {{ $isCollectionsRoute && $currentCollectionType === 'group' ? 'active' : '' }}">
                            <span>Group Tours</span>
                            <span class="pill-badge pill-muted">{{ $adminNavCounts['group_tours'] ?? 0 }}</span>
                        </a>
                    </div>
                </div>

                @php
                    $isTestimonialsRoute = request()->routeIs('admin.testimonials.*');
                    $currentTestimonialType = request()->query('type') ?? (isset($testimonial) && $testimonial instanceof \App\Models\Testimonial ? $testimonial->type : null);
                @endphp
                <div class="sidebar-group {{ $isTestimonialsRoute ? 'is-open' : '' }}" data-sidebar-group>
                    <button type="button" class="sidebar-link sidebar-group-toggle {{ $isTestimonialsRoute ? 'active' : '' }}" aria-expanded="{{ $isTestimonialsRoute ? 'true' : 'false' }}">
                        <span class="sidebar-link-left"><i class="fa fa-star-o"></i> Testimonials</span>
                        <i class="fa fa-chevron-down sidebar-group-chevron"></i>
                    </button>
                    <div class="sidebar-subnav">
                        <a href="{{ route('admin.testimonials.index', ['type' => 'client_feedback']) }}" class="sidebar-sublink {{ $isTestimonialsRoute && $currentTestimonialType === 'client_feedback' ? 'active' : '' }}">
                            <span>Client Feedback</span>
                            <span class="pill-badge pill-muted">{{ $adminNavCounts['client_feedback'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('admin.testimonials.index', ['type' => 'video_feedback']) }}" class="sidebar-sublink {{ $isTestimonialsRoute && $currentTestimonialType === 'video_feedback' ? 'active' : '' }}">
                            <span>Video Feedback</span>
                            <span class="pill-badge pill-muted">{{ $adminNavCounts['video_feedback'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('admin.testimonials.index', ['type' => 'travel_story']) }}" class="sidebar-sublink {{ $isTestimonialsRoute && $currentTestimonialType === 'travel_story' ? 'active' : '' }}">
                            <span>Travel Stories</span>
                            <span class="pill-badge pill-muted">{{ $adminNavCounts['travel_story'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('admin.testimonials.index', ['type' => 'tripadvisor']) }}" class="sidebar-sublink {{ $isTestimonialsRoute && $currentTestimonialType === 'tripadvisor' ? 'active' : '' }}">
                            <span>Tripadvisor Review</span>
                            <span class="pill-badge pill-muted">{{ $adminNavCounts['tripadvisor'] ?? 0 }}</span>
                        </a>
                    </div>
                </div>

                <a href="{{ route('admin.hero-slides.index') }}" class="sidebar-link {{ request()->routeIs('admin.hero-slides.*') ? 'active' : '' }}">
                    <span class="sidebar-link-left"><i class="fa fa-picture-o"></i> Hero Slides</span>
                    <span class="pill-badge pill-muted">{{ $adminNavCounts['hero_slides'] ?? 0 }}</span>
                </a>

                <a href="{{ route('admin.enquiries.index') }}" class="sidebar-link {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">
                    <span class="sidebar-link-left"><i class="fa fa-comment-o"></i> Enquiries</span>
                    <span class="pill-badge {{ ($adminNavCounts['enquiries'] ?? 0) > 0 ? 'pill-red' : 'pill-muted' }}">{{ $adminNavCounts['enquiries'] ?? 0 }}</span>
                </a>

                @php
                    $isPagesRoute = request()->routeIs('admin.pages.*');
                    $currentPageId = request()->route('page') instanceof \App\Models\Page ? request()->route('page')->id : null;
                    try {
                        $sidebarPages = \Illuminate\Support\Facades\Schema::hasTable('pages')
                            ? \App\Models\Page::orderBy('id')->get(['id', 'title', 'slug'])
                            : collect();
                    } catch (\Throwable $e) {
                        $sidebarPages = collect();
                    }
                @endphp
                <div class="sidebar-group {{ $isPagesRoute ? 'is-open' : '' }}" data-sidebar-group>
                    <button type="button" class="sidebar-link sidebar-group-toggle {{ $isPagesRoute ? 'active' : '' }}" aria-expanded="{{ $isPagesRoute ? 'true' : 'false' }}">
                        <span class="sidebar-link-left"><i class="fa fa-file-text-o"></i> Pages</span>
                        <i class="fa fa-chevron-down sidebar-group-chevron"></i>
                    </button>
                    <div class="sidebar-subnav">
                        <a href="{{ route('admin.pages.home') }}" class="sidebar-sublink {{ request()->routeIs('admin.pages.home') ? 'active' : '' }}">
                            <span>Home Page</span>
                        </a>
                        @foreach($sidebarPages as $sp)
                            <a href="{{ route('admin.pages.edit', $sp) }}" class="sidebar-sublink {{ request()->routeIs('admin.pages.edit') && (int) $currentPageId === (int) $sp->id ? 'active' : '' }}">
                                <span>{{ $sp->title }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                @php
                    $isPartnersNewsRoute = request()->routeIs('admin.partners.*') || request()->routeIs('admin.subscribers.*');
                @endphp
                <div class="sidebar-group {{ $isPartnersNewsRoute ? 'is-open' : '' }}" data-sidebar-group>
                    <button type="button" class="sidebar-link sidebar-group-toggle {{ $isPartnersNewsRoute ? 'active' : '' }}" aria-expanded="{{ $isPartnersNewsRoute ? 'true' : 'false' }}">
                        <span class="sidebar-link-left"><i class="fa fa-handshake-o"></i> Partners &amp; News</span>
                        <i class="fa fa-chevron-down sidebar-group-chevron"></i>
                    </button>
                    <div class="sidebar-subnav">
                        <a href="{{ route('admin.partners.index') }}" class="sidebar-sublink {{ request()->routeIs('admin.partners.*') ? 'active' : '' }}">
                            <span>Partners</span>
                            <span class="pill-badge pill-muted">{{ $adminNavCounts['partners'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('admin.subscribers.index') }}" class="sidebar-sublink {{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}">
                            <span>Newsletter</span>
                            <span class="pill-badge pill-muted">{{ $adminNavCounts['subscribers'] ?? 0 }}</span>
                        </a>
                    </div>
                </div>

                <div class="nav-section-label">Admin</div>

                <a href="{{ route('admin.settings') }}" class="sidebar-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <span class="sidebar-link-left"><i class="fa fa-cog"></i> Settings</span>
                </a>

                <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
                    <span class="sidebar-link-left"><i class="fa fa-external-link"></i> View Website</span>
                </a>
            </nav>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="topbar-left">
                    <button type="button" class="sidebar-toggle-btn" id="topbarMenuBtn" title="Menu">
                        <i class="fa fa-bars"></i>
                    </button>
                    <div class="topbar-search">
                        <input type="text" placeholder="Search... (⌘K)">
                        <i class="fa fa-search"></i>
                    </div>
                </div>

                <div class="topbar-right">
                    <button type="button" class="icon-btn" title="Fullscreen" onclick="document.fullscreenElement ? document.exitFullscreen() : document.documentElement.requestFullscreen()">
                        <i class="fa fa-expand"></i>
                    </button>
                    <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="icon-btn" title="New Enquiries ({{ $adminNavCounts['enquiries'] ?? 0 }})">
                        <i class="fa fa-bell-o"></i>
                        @if(($adminNavCounts['enquiries'] ?? 0) > 0)
                            <span class="notif-dot">{{ $adminNavCounts['enquiries'] }}</span>
                        @endif
                    </a>

                    <div class="user-menu">
                        <button type="button" class="user-trigger" id="adminUserBtn">
                            <span class="user-avatar">{{ auth()->user()->initials() }}</span>
                            <span>{{ auth()->user()->name }}</span>
                            <i class="fa fa-angle-down" style="color: #6b7280;"></i>
                        </button>
                        <div class="user-dropdown" id="adminUserDropdown">
                            <div class="user-dropdown-header">
                                <div style="font-weight: 600; font-size: 13px;">{{ auth()->user()->name }}</div>
                                <div style="font-size: 12px; color: #6b7280;">{{ auth()->user()->email }}</div>
                            </div>
                            <a href="{{ route('admin.settings') }}" class="user-dropdown-item">
                                <i class="fa fa-cog"></i> Settings
                            </a>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="user-dropdown-item" style="color: #dc2626;">
                                    <i class="fa fa-sign-out"></i> Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="admin-content">
                @if(session('success'))
                    <div class="alert-success-metis">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert-error-metis">
                        @foreach($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <div class="tt-confirm-backdrop" id="ttConfirmBackdrop" role="dialog" aria-modal="true" aria-labelledby="ttConfirmTitle">
        <div class="tt-confirm-modal">
            <div class="tt-confirm-icon"><i class="fa fa-trash-o"></i></div>
            <h3 class="tt-confirm-title" id="ttConfirmTitle">Confirm Deletion</h3>
            <p class="tt-confirm-msg" id="ttConfirmMsg">Are you sure you want to delete this item? This action cannot be undone.</p>
            <div class="tt-confirm-actions">
                <button type="button" class="tt-confirm-cancel" id="ttConfirmCancelBtn">Cancel</button>
                <button type="button" class="tt-confirm-ok" id="ttConfirmOkBtn">Yes, Delete</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <script>
        (function() {
            var sidebar = document.getElementById('adminSidebar');
            var topBtn = document.getElementById('topbarMenuBtn');
            var sideBtn = document.getElementById('sidebarCloseBtn');

            function toggleSidebar() {
                if (window.innerWidth <= 991) {
                    sidebar.classList.toggle('open-mobile');
                } else {
                    sidebar.classList.toggle('collapsed');
                }
            }

            if (topBtn) topBtn.addEventListener('click', toggleSidebar);
            if (sideBtn) sideBtn.addEventListener('click', toggleSidebar);

            document.querySelectorAll('[data-sidebar-group] .sidebar-group-toggle').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var group = this.closest('[data-sidebar-group]');
                    if (!group) return;
                    var isOpen = group.classList.toggle('is-open');
                    this.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            });

            var userBtn = document.getElementById('adminUserBtn');
            var userDrop = document.getElementById('adminUserDropdown');
            if (userBtn && userDrop) {
                userBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDrop.classList.toggle('show');
                });
                document.addEventListener('click', function(e) {
                    if (!e.target.closest('.user-menu')) {
                        userDrop.classList.remove('show');
                    }
                });
            }

            function syncBulkState(targetKey) {
                var table = document.querySelector('[data-bulk-table="' + targetKey + '"]');
                var form = document.querySelector('[data-bulk-form="' + targetKey + '"]');
                if (!table || !form) return;

                var rowChecks = table.querySelectorAll('.tt-row-check');
                var selectAll = table.querySelector('.tt-select-all');
                var checked = Array.prototype.slice.call(rowChecks).filter(function(cb) { return cb.checked; });

                var countEl = form.querySelector('.tt-bulk-count');
                var btn = form.querySelector('.tt-bulk-delete-btn');
                var hiddenWrap = form.querySelector('.tt-bulk-hidden-ids');

                if (countEl) countEl.textContent = checked.length;
                if (btn) btn.disabled = checked.length === 0;

                if (hiddenWrap) {
                    hiddenWrap.innerHTML = '';
                    var inputName = form.getAttribute('data-bulk-input') || 'ids[]';
                    checked.forEach(function(cb) {
                        var input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = inputName;
                        input.value = cb.value;
                        hiddenWrap.appendChild(input);
                    });
                }

                if (selectAll && rowChecks.length > 0) {
                    selectAll.checked = checked.length === rowChecks.length;
                    selectAll.indeterminate = checked.length > 0 && checked.length < rowChecks.length;
                }
            }

            document.querySelectorAll('[data-bulk-table]').forEach(function(table) {
                var key = table.getAttribute('data-bulk-table');
                var selectAll = table.querySelector('.tt-select-all');
                if (selectAll) {
                    selectAll.addEventListener('change', function() {
                        table.querySelectorAll('.tt-row-check').forEach(function(cb) {
                            cb.checked = selectAll.checked;
                        });
                        syncBulkState(key);
                    });
                }
                table.querySelectorAll('.tt-row-check').forEach(function(cb) {
                    cb.addEventListener('change', function() {
                        syncBulkState(key);
                    });
                });
                syncBulkState(key);
            });

            var confirmBackdrop = document.getElementById('ttConfirmBackdrop');
            var confirmTitleEl = document.getElementById('ttConfirmTitle');
            var confirmMsgEl = document.getElementById('ttConfirmMsg');
            var confirmOkBtn = document.getElementById('ttConfirmOkBtn');
            var confirmCancelBtn = document.getElementById('ttConfirmCancelBtn');
            var pendingConfirmCallback = null;

            function closeConfirmModal() {
                if (confirmBackdrop) confirmBackdrop.classList.remove('is-open');
                pendingConfirmCallback = null;
            }

            window.ttOpenConfirm = function(opts) {
                if (!confirmBackdrop) return;
                confirmTitleEl.textContent = (opts && opts.title) || 'Confirm Deletion';
                confirmMsgEl.textContent = (opts && opts.message) || 'Are you sure you want to continue? This cannot be undone.';
                confirmOkBtn.textContent = (opts && opts.confirmLabel) || 'Yes, Delete';
                pendingConfirmCallback = (opts && typeof opts.onConfirm === 'function') ? opts.onConfirm : null;
                confirmBackdrop.classList.add('is-open');
            };

            if (confirmCancelBtn) confirmCancelBtn.addEventListener('click', closeConfirmModal);
            if (confirmBackdrop) {
                confirmBackdrop.addEventListener('click', function(e) {
                    if (e.target === confirmBackdrop) closeConfirmModal();
                });
            }
            if (confirmOkBtn) {
                confirmOkBtn.addEventListener('click', function() {
                    var cb = pendingConfirmCallback;
                    closeConfirmModal();
                    if (cb) cb();
                });
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && confirmBackdrop && confirmBackdrop.classList.contains('is-open')) {
                    closeConfirmModal();
                }
            });

            document.addEventListener('submit', function(e) {
                var form = e.target;
                if (form && form.hasAttribute('data-confirm') && form.getAttribute('data-confirmed') !== '1') {
                    e.preventDefault();
                    window.ttOpenConfirm({
                        title: form.getAttribute('data-confirm-title') || 'Confirm Deletion',
                        message: form.getAttribute('data-confirm'),
                        confirmLabel: form.getAttribute('data-confirm-ok') || 'Yes, Delete',
                        onConfirm: function() {
                            form.setAttribute('data-confirmed', '1');
                            form.submit();
                        }
                    });
                }
            });

            window.ttConfirmBulkDelete = function(form) {
                if (form.getAttribute('data-confirmed') === '1') {
                    return true;
                }
                var count = form.querySelectorAll('.tt-bulk-hidden-ids input').length;
                if (count === 0) return false;
                window.ttOpenConfirm({
                    title: 'Delete Selected Items',
                    message: 'Delete ' + count + ' selected item(s)? This cannot be undone.',
                    confirmLabel: 'Delete (' + count + ')',
                    onConfirm: function() {
                        form.setAttribute('data-confirmed', '1');
                        form.submit();
                    }
                });
                return false;
            };

            document.querySelectorAll('.metis-table').forEach(function(table) {
                var headers = Array.prototype.slice.call(table.querySelectorAll('thead th')).map(function(th, idx) {
                    if (th.classList.contains('tt-check-col')) return 'Select';
                    var text = (th.textContent || '').trim();
                    return text || ('Col ' + (idx + 1));
                });
                table.querySelectorAll('tbody tr').forEach(function(tr) {
                    var cells = tr.querySelectorAll('td');
                    if (cells.length === 1 && cells[0].hasAttribute('colspan')) return;
                    cells.forEach(function(td, idx) {
                        if (!td.hasAttribute('data-label') && headers[idx]) {
                            td.setAttribute('data-label', headers[idx]);
                        }
                    });
                });
            });

            window.ttInitRichEditor = function(textarea) {
                if (!textarea || textarea.dataset.ttEditorInit === '1' || typeof Quill === 'undefined') {
                    return;
                }
                textarea.dataset.ttEditorInit = '1';
                textarea.removeAttribute('required');

                var wrap = document.createElement('div');
                wrap.className = 'tt-quill-wrap' + (textarea.rows && textarea.rows <= 2 ? ' tt-quill-sm' : '');
                var editorDiv = document.createElement('div');
                wrap.appendChild(editorDiv);

                textarea.parentNode.insertBefore(wrap, textarea);
                textarea.style.display = 'none';

                var quill = new Quill(editorDiv, {
                    theme: 'snow',
                    placeholder: textarea.getAttribute('placeholder') || 'Write content here...',
                    modules: {
                        toolbar: [
                            [{ header: [2, 3, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ list: 'ordered' }, { list: 'bullet' }],
                            ['blockquote', 'link'],
                            ['clean']
                        ]
                    }
                });

                if (textarea.value && textarea.value.trim() !== '') {
                    quill.clipboard.dangerouslyPasteHTML(textarea.value);
                }

                quill.on('text-change', function() {
                    var isEmpty = quill.getText().trim() === '' && !quill.root.querySelector('img');
                    textarea.value = isEmpty ? '' : quill.root.innerHTML;
                    textarea.dispatchEvent(new Event('input', { bubbles: true }));
                });
            };

            window.ttInitRichEditors = function(scope) {
                (scope || document).querySelectorAll('textarea.tt-rich-editor').forEach(function(ta) {
                    window.ttInitRichEditor(ta);
                });
            };

            window.ttInitRichEditors(document);

            document.addEventListener('click', function(e) {
                var btn = e.target.closest('.tt-password-toggle');
                if (!btn) return;
                var wrap = btn.closest('.tt-password-wrap');
                var input = wrap ? wrap.querySelector('input') : null;
                if (!input) return;
                var isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                var icon = btn.querySelector('i');
                if (icon) {
                    icon.className = isPassword ? 'fa fa-eye-slash' : 'fa fa-eye';
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
