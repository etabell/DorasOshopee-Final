<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Accounts | Dora's Oshoppe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3b3183;
            --secondary-color: #6c757d;
            --success-color: #23b07a;
            --danger-color: #e05252;
            --warning-color: #f08a24;
            --light-bg: #f5f7fb;
            --card-shadow: 0 2px 4px rgba(0,0,0,0.04);
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            background: var(--light-bg);
            padding-top: 0;
        }

        .sidebar { 
            min-width: 220px; 
            max-width: 220px; 
            background: #fff; 
            border-right: 1px solid #eef2f7; 
            height: 100vh; 
            position: fixed; 
            top: 0; 
            left: 0; 
            padding: 22px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar.collapsed {
            min-width: 70px;
            max-width: 70px;
        }

        .sidebar.collapsed .brand-text,
        .sidebar.collapsed .nav-link span:not(.fa),
        .sidebar.collapsed .nav-link .fa-chevron-down {
            display: none;
        }

        .sidebar.collapsed .brand {
            justify-content: center;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            text-align: center;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
        }

        .brand { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            margin-bottom: 18px; 
            flex-shrink: 0; 
        }

        .brand img { 
            width: 100px; 
            height: 100px;
            object-fit: contain;
        }

        .brand-text {
            flex: 1;
        }

        .sidebar .nav-link { 
            color: #5b5f72; 
            padding: 12px 8px; 
            border-radius: 10px; 
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link.active { 
            background: #efeaff; 
            color: var(--primary-color); 
            font-weight: 600; 
        }

        .sidebar .nav-link:hover { 
            background: #f8f9fa; 
            transform: translateX(2px);
        }

        .sidebar .nav-link i { 
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            margin-top: 18px;
        }
        
        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }
        
        .sidebar-nav::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }
        
        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        .nav .nav-link.dropdown-toggle::after {
            float: right;
            margin-top: 6px;
            margin-left: auto;
        }
        
        .nav .nav.flex-column.ms-3 {
            border-left: 2px solid #eef2f7;
            margin-left: 12px !important;
            padding-left: 8px;
        }
        
        .nav .nav.flex-column.ms-3 .nav-link {
            padding: 10px 12px;
            font-size: 0.9rem;
            border-radius: 6px;
        }

        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1001;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .content-wrap { 
            margin-left: 240px; 
            padding: 28px;
            transition: all 0.3s ease;
        }

        .content-wrap.expanded {
            margin-left: 0;
        }

        .topbar { 
            background: transparent; 
            display: flex; 
            gap: 16px; 
            align-items: flex-start; 
            justify-content: space-between; 
            margin-bottom: 22px; 
            flex-wrap: wrap;
        }

        .page-title-section {
            flex: 1;
            min-width: 250px;
        }

        .search-input { 
            max-width: 400px; 
            width: 100%; 
            min-width: 250px;
        }

        .user-section {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 16px;
            min-width: 300px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .user-details {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 1rem;
            line-height: 1.2;
        }
        
        .user-role {
            color: var(--secondary-color);
            font-size: 0.875rem;
            line-height: 1.2;
        }
        
        .user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            object-fit: cover;
        }
        
        .user-dropdown {
            position: relative;
        }
        
        .user-dropdown-toggle {
            background: none;
            border: none;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: background 0.2s;
        }
        
        .user-dropdown-toggle:hover {
            background: #f8f9fa;
        }
        
        .user-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 8px 0;
            min-width: 150px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            z-index: 1000;
            margin-top: 8px;
            display: none;
        }
        
        .user-dropdown-item {
            padding: 8px 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #5b5f72;
            text-decoration: none;
            transition: background 0.2s;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }
        
        .user-dropdown-item:hover {
            background: #f8f9fa;
            color: var(--primary-color);
        }

        .search-filter-section {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: space-between;
            width: 100%;
        }

        .filter-container {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            width: 100%;
        }

        .search-filter-row {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            flex-wrap: nowrap;
        }

        .search-input {
            flex: 1;
            min-width: 250px;
            max-width: 500px;
        }

        .filter-dropdown {
            position: relative;
            flex-shrink: 0;
        }

        .filter-toggle {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 0.375rem 0.75rem;
            height: 38px;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .filter-toggle:hover {
            background: #f8f9fa;
            border-color: #adb5bd;
        }

        .filter-toggle.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .filter-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            min-width: 300px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            margin-top: 8px;
            display: none;
            z-index: 1000;
        }

        .filter-menu.show {
            display: block;
        }

        @media (max-width: 768px) {
            .search-filter-row {
                flex-wrap: wrap;
            }
            
            .search-input {
                max-width: 100%;
                min-width: 100%;
            }
            
            .filter-toggle {
                width: 100%;
                justify-content: center;
            }
            
            .filter-menu {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 90%;
                max-width: 400px;
                max-height: 80vh;
                overflow-y: auto;
            }
        }

        .filter-section {
            margin-bottom: 16px;
        }
        
        .filter-section:last-child {
            margin-bottom: 0;
        }
        
        .filter-section-title {
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 8px;
            color: var(--primary-color);
        }
        
        .filter-options {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        
        .filter-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 0;
            cursor: pointer;
        }
        
        .filter-option input[type="checkbox"],
        .filter-option input[type="radio"] {
            margin: 0;
        }
        
        .filter-option label {
            cursor: pointer;
            font-size: 0.875rem;
            margin: 0;
        }
        
        .filter-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #eef2f7;
            flex-wrap: nowrap;
            justify-content: space-between;
        }

        .btn-apply, .btn-clear {
            flex: 1;
            min-width: 0;
            white-space: nowrap;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            font-size: 0.875rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-apply {
            background: var(--primary-color);
            color: white;
        }

        .btn-apply:hover {
            background: #2a2265;
        }

        .btn-clear {
            background: var(--secondary-color);
            color: white;
        }

        .btn-clear:hover {
            background: #5a6268;
        }

        .active-filters {
            display: none;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            flex-wrap: wrap;
            width: 100%;
            justify-content: flex-end;
        }
        
        .active-filters.has-filters {
            display: flex;
        }
        
        .filter-tag {
            background: #e9ecef;
            border: 1px solid #dee2e6;
            border-radius: 16px;
            padding: 4px 12px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .filter-tag-remove {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--secondary-color);
            padding: 0;
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .filter-container {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            margin-top: 20px;
            width: 100%;
        }

        .table-card {
            border-radius: 12px;
            border: none;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }
        
        .table th {
            border-top: none;
            font-weight: 600;
            color: #5b5f72;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 16px;
            white-space: nowrap;
        }

        .table th.sortable {
            cursor: pointer;
            user-select: none;
            position: relative;
            padding-right: 30px;
            transition: background-color 0.2s;
        }

        .table th.sortable:hover {
            background-color: #f8f9fa;
        }

        .table th.sortable .sort-icon {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary-color);
            font-size: 0.75rem;
        }

        .table th.sortable.active .sort-icon {
            color: var(--primary-color);
        }

        .table th.sortable .sort-icon i {
            display: block;
        }
        
        .table td {
            padding: 16px;
            vertical-align: middle;
            border-color: #f1f3f4;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            white-space: nowrap;
        }
        
        .status-active {
            color: var(--success-color);
        }
        
        .status-inactive {
            color: var(--danger-color);
        }

        .role-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            white-space: nowrap;
        }
        
        .role-admin {
            color: var(--primary-color);
        }
        
        .role-cashier {
            color: #1a73e8;
        }

        .action-buttons {
            display: flex;
            gap: 4px;
            flex-wrap: nowrap;
        }

        .action-buttons .btn {
            padding: 6px 8px;
            font-size: 0.8rem;
        }

        .modal-header {
            border-bottom: 1px solid #eef2f7;
            padding: 20px 24px;
        }
        
        .modal-footer {
            border-top: 1px solid #eef2f7;
            padding: 16px 24px;
        }
        
        .modal-title {
            font-weight: 600;
            color: var(--primary-color);
        }

        .modal-dialog.modal-lg {
            max-width: 600px;
        }

        .modal-dialog.modal-xl {
            max-width: 900px;
        }

        .btn-primary, .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

        .btn-outline-primary {
            color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color) !important;
            color: white !important;
        }

        .btn-outline-warning {
            color: var(--warning-color) !important;
            border-color: var(--warning-color) !important;
        }

        .btn-outline-warning:hover {
            background-color: var(--warning-color) !important;
            border-color: var(--warning-color) !important;
        }

        .btn-outline-warning:hover,
        .btn-outline-warning:hover i,
        .btn-outline-warning:hover .fa-pencil {
            color: white !important;
        }

        .pagination-wrapper {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            margin-top: 20px;
            width: 100%;
        }

        .pagination-container {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            width: 100%;
        }

        .pagination-info {
            align-self: flex-start;
            margin-bottom: 10px;
        }

        .pagination .page-link {
            color: var(--primary-color);
            border: 1px solid #dee2e6;
            padding: 8px 12px;
            font-size: 0.875rem;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .pagination .page-link:hover {
            background-color: #f8f9fa;
            color: var(--primary-color);
        }

        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #fff;
        }

        .page-info {
            font-size: 0.875rem;
            color: var(--secondary-color);
        }

        @media (max-width: 1199.98px) {
            .sidebar {
                min-width: 200px;
                max-width: 200px;
            }
            
            .content-wrap {
                margin-left: 220px;
                padding: 24px;
            }
        }

        @media (max-width: 991.98px) {
            .sidebar { 
                position: fixed;
                transform: translateX(-100%);
                z-index: 1000;
                width: 280px;
                max-width: 280px;
                box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            }
            
            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .sidebar-toggle {
                display: flex;
            }

            .content-wrap { 
                margin-left: 0; 
                padding: 70px 16px 16px;
            }
            
            .topbar {
                flex-direction: column;
                align-items: stretch;
                gap: 20px;
            }
            
            .page-title-section {
                min-width: 100%;
                text-align: center;
            }
            
            .user-section {
                align-items: stretch;
                min-width: 100%;
            }
            
            .search-filter-section {
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .search-input {
                min-width: 100%;
                max-width: 100%;
            }
            
            .filter-menu {
                right: auto;
                left: 0;
                min-width: 280px;
            }
            
            .filter-toggle {
                min-width: 120px;
            }
            
            .user-dropdown-menu {
                right: auto;
                left: 0;
            }
            
            .filter-container {
                align-items: stretch;
            }
            
            .active-filters {
                justify-content: flex-start;
            }

            .user-dropdown {
                width: 100%;
            }

            .user-dropdown-toggle {
                width: 100%;
                justify-content: center;
            }

            .table-responsive {
                border-radius: 8px;
            }

            .table th,
            .table td {
                padding: 12px 8px;
                font-size: 0.9rem;
            }

            .action-buttons {
                flex-direction: column;
                gap: 4px;
            }

            .action-buttons .btn {
                padding: 4px 6px;
                font-size: 0.75rem;
            }

            .pagination .page-link {
                padding: 6px 10px;
                font-size: 0.8rem;
            }

            .pagination-container {
                align-items: center;
            }
            
            .pagination-info {
                align-self: center;
                text-align: center;
                width: 100%;
                margin-bottom: 15px;
            }
        }

        @media (max-width: 767.98px) {
            .content-wrap {
                padding: 70px 12px 12px;
            }

            .topbar {
                margin-bottom: 16px;
            }

            .table-card .card-body {
                padding: 16px;
            }

            .table th,
            .table td {
                padding: 10px 6px;
                font-size: 0.85rem;
            }

            .status-badge,
            .role-badge {
                padding: 4px 8px;
                font-size: 0.7rem;
            }

            .modal-dialog {
                margin: 20px auto;
            }

            .filter-menu {
                min-width: 250px;
            }

            .search-filter-section {
                flex-direction: column;
            }

            .search-input,
            .filter-toggle {
                width: 100%;
            }

            .table th:nth-child(3), 
            .table td:nth-child(3),
            .table th:nth-child(6), 
            .table td:nth-child(6) {
                display: none;
            }

            .pagination {
                flex-wrap: wrap;
                justify-content: center;
            }

            .pagination-container {
                align-items: center;
            }
            
            .pagination-info {
                text-align: center;
                margin-bottom: 10px;
                width: 100%;
            }
        }

        @media (max-width: 575.98px) {
            .content-wrap {
                padding: 70px 8px 8px;
            }

            .sidebar {
                width: 100%;
                max-width: 100%;
            }

            .table-responsive {
                font-size: 0.8rem;
            }

            .table th,
            .table td {
                padding: 8px 4px;
            }

            .modal-dialog {
                margin: 10px auto;
            }

            .modal-body .row {
                margin-left: -8px;
                margin-right: -8px;
            }

            .modal-body .col-md-6 {
                padding-left: 8px;
                padding-right: 8px;
            }

            .btn-group {
                flex-direction: column;
                width: 100%;
            }

            .btn-group .btn {
                border-radius: 4px !important;
                margin-bottom: 4px;
            }

            .table th:nth-child(2),
            .table td:nth-child(2) {
                display: none;
            }

            .pagination .page-link {
                padding: 4px 8px;
                font-size: 0.75rem;
            }
        }

        @media print {
            .sidebar,
            .topbar .user-section,
            .btn,
            .action-buttons {
                display: none !important;
            }

            .content-wrap {
                margin-left: 0 !important;
                padding: 0 !important;
            }

            .table-card {
                box-shadow: none !important;
                border: 1px solid #dee2e6 !important;
            }
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }

        .sidebar-overlay.active {
            display: block;
        }

        select option:disabled {
            color: #6c757d;
            background-color: #f8f9fa;
        }

        .readonly-field {
            background-color: #f8f9fa;
            color: #6c757d;
            cursor: not-allowed;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 0.375rem 0.75rem;
            width: 100%;
        }
        
        .email-suggestion {
            font-size: 0.85rem;
            color: var(--primary-color);
            margin-top: 4px;
            display: none;
        }
        
        .email-suggestion.show {
            display: block;
        }
    </style>
</head>
<body>
@php
    $user = Auth::user() ?? null;
    $employeeName = 'Admin';
    $employeeId = null;
    
    if ($user) {
        if (isset($user->employee) && $user->employee) {
            $employeeName = $user->employee->EmployeeName ?? 
                           ($user->employee->EmployeeFName . ' ' . $user->employee->EmployeeLName) ?? 
                           $user->name;
            $employeeId = $user->employee->EmployeeID ?? null;
        }
        elseif (isset($user->EmployeeName)) {
            $employeeName = $user->EmployeeName;
            $employeeId = $user->EmployeeID ?? null;
        }
        else {
            $employeeName = $user->name ?? 'Admin';
        }
    }
    
    // Get current filter values from request
    $search = request('search', '');
    $roleFilter = request('role', []);
    $statusFilter = request('status', []);
    
    // Convert arrays to proper format
    if (!is_array($roleFilter)) {
        $roleFilter = $roleFilter ? explode(',', $roleFilter) : [];
    }
    if (!is_array($statusFilter)) {
        $statusFilter = $statusFilter ? explode(',', $statusFilter) : [];
    }
    
    // Default to both statuses if none selected
    if (empty($statusFilter)) {
        $statusFilter = ['Active', 'Inactive'];
    }
@endphp

<button class="sidebar-toggle" id="sidebarToggle">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <img src="{{ asset('images/logo_.png') }}" alt="Logo">
        <div class="brand-text">
            <div style="font-weight:600">Dora's Oshoppe</div>
            <small class="text-muted">Gift Shop</small>
        </div>
    </div>

    <div class="sidebar-nav">
        <nav class="nav flex-column">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link active" href="{{ route('admin.accounts') }}">
                <i class="fas fa-user-circle"></i>
                <span>Accounts</span>
            </a>

            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#recordsSubmenu">
                <i class="fas fa-archive"></i>
                <span>Records</span>
            </a>
            <div class="collapse" id="recordsSubmenu">
                <div class="nav flex-column ms-3">
                    <a class="nav-link" href="{{ route('admin.supplier') }}">
                        <i class="fas fa-truck"></i>
                        <span>Suppliers</span>
                    </a>
                    <a class="nav-link" href="{{ route('admin.employees') }}">
                        <i class="fas fa-users"></i>
                        <span>Employees</span>
                    </a>
                    <a class="nav-link" href="{{ route('admin.products') }}">
                        <i class="fas fa-box"></i>
                        <span>Products</span>
                    </a>
                </div>
            </div>

            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#transactionsSubmenu">
                <i class="fas fa-exchange-alt"></i>
                <span>Inventory</span>
            </a>
            <div class="collapse" id="transactionsSubmenu">
                <div class="nav flex-column ms-3">
                    <a class="nav-link" href="{{ route('admin.stockin') }}">
                        <i class="fas fa-arrow-circle-down"></i>
                        <span>Stock In</span>
                    </a>
                    <a class="nav-link" href="{{ route('admin.pullout') }}">
                        <i class="fas fa-arrow-circle-up"></i>
                        <span>Pullouts</span>
                    </a>
                </div>
            </div>

            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#reportsSubmenu">
                <i class="fas fa-chart-bar"></i>
                <span>Reports</span>
            </a>
            <div class="collapse" id="reportsSubmenu">
                <div class="nav flex-column ms-3">
                    <a class="nav-link" href="{{ route('admin.transaction') }}">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <span>Transaction</span>
                    </a>
                    <a class="nav-link" href="{{ route('admin.inventory') }}">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Inventory</span>
                    </a>
                </div>
            </div>
        </nav>
    </div>
</aside>

<main class="content-wrap" id="contentWrap">
    <div class="topbar">
        <div class="page-title-section">
            <h4 class="mb-1">Account Management</h4>
        </div>

        <div class="user-section">
            <div class="user-dropdown">
                <button class="user-dropdown-toggle" id="userDropdownToggle">
                    <img src="{{ asset('images/logo_.png') }}" alt="avatar" class="user-avatar">
                    <div class="user-details">
                        <div class="user-name">{{ $employeeName }}</div>
                        <div class="user-role">
                            @if($employeeId)
                                 Admin
                            @endif
                        </div>
                    </div>
                    <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
                </button>
                
                <div class="user-dropdown-menu" id="userDropdownMenu">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="user-dropdown-item">
                            <i class="fas fa-sign-out-alt me-2"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="filter-container">
                <div class="search-filter-section">
                    <form method="GET" action="{{ route('admin.accounts') }}" class="filter-form" id="filterForm">
                        <div class="search-filter-row">
                            <div class="input-group search-input">
                                <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" placeholder="Search..." id="searchInput" name="search" value="{{ $search }}">
                            </div>
                            
                            <div class="filter-dropdown">
                                <button type="button" class="filter-toggle" id="filterToggle">
                                    <i class="fas fa-filter"></i>
                                    <span>Filter</span>
                                    <i class="fas fa-chevron-down ms-1" style="font-size: 0.8rem;"></i>
                                </button>
                                
                                <div class="filter-menu" id="filterMenu" style="display: none;">
                                    <div class="filter-section">
                                        <div class="filter-section-title">Account Role</div>
                                        <div class="filter-options">
                                            <div class="filter-option">
                                                <input type="checkbox" id="role-all" 
                                                    {{ empty($roleFilter) ? 'checked' : '' }}>
                                                <label for="role-all">All Roles</label>
                                            </div>
                                            <div class="filter-option">
                                                <input type="checkbox" id="role-admin" name="role_admin" 
                                                    {{ in_array('Admin', $roleFilter) ? 'checked' : '' }}>
                                                <label for="role-admin">Administrator</label>
                                            </div>
                                            <div class="filter-option">
                                                <input type="checkbox" id="role-cashier" name="role_cashier" 
                                                    {{ in_array('Cashier', $roleFilter) ? 'checked' : '' }}>
                                                <label for="role-cashier">Cashier</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="filter-section">
                                        <div class="filter-section-title">Account Status</div>
                                        <div class="filter-options">
                                            <div class="filter-option">
                                                <input type="checkbox" id="status-active" name="status_active" 
                                                    {{ in_array('Active', $statusFilter) ? 'checked' : '' }}>
                                                <label for="status-active">Active</label>
                                            </div>
                                            <div class="filter-option">
                                                <input type="checkbox" id="status-inactive" name="status_inactive" 
                                                    {{ in_array('Inactive', $statusFilter) ? 'checked' : '' }}>
                                                <label for="status-inactive">Inactive</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="filter-actions">
                                        <button type="submit" class="btn-apply" id="applyFilters">Apply Filters</button>
                                        <button type="button" class="btn-clear" id="clearFilters">Reset Filters</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Hidden inputs for role filters -->
                        @foreach($roleFilter as $role)
                            <input type="hidden" name="role[]" value="{{ $role }}">
                        @endforeach
                        <!-- Hidden inputs for status filters -->
                        @foreach($statusFilter as $status)
                            <input type="hidden" name="status[]" value="{{ $status }}">
                        @endforeach
                    </form>
                </div>
                
                <div class="active-filters" id="activeFilters">
                    @if($search)
                        <div class="filter-tag">
                            <span>Search: "{{ $search }}"</span>
                            <button class="filter-tag-remove" data-filter="search" data-value="{{ $search }}">×</button>
                        </div>
                    @endif
                    @if(!empty($roleFilter))
                        @foreach($roleFilter as $role)
                            <div class="filter-tag">
                                <span>Role: {{ $role }}</span>
                                <button class="filter-tag-remove" data-filter="role" data-value="{{ $role }}">×</button>
                            </div>
                        @endforeach
                    @endif
                    @if(count($statusFilter) == 1)
                        @foreach($statusFilter as $status)
                            <div class="filter-tag">
                                <span>Status: {{ $status }}</span>
                                <button class="filter-tag-remove" data-filter="status" data-value="{{ $status }}">×</button>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <h5 class="card-title mb-0">User Accounts</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAccountModal">
                    <i class="fas fa-plus me-2"></i>New Account
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            @php
                                $currentSort = request('sort', 'UserID');
                                $currentDirection = request('direction', 'asc');
                                
                                function getSortUrl($column, $currentSort, $currentDirection) {
                                    $params = request()->all();
                                    $params['sort'] = $column;
                                    
                                    // Toggle direction if clicking the same column
                                    if ($currentSort === $column && $currentDirection === 'asc') {
                                        $params['direction'] = 'desc';
                                    } else {
                                        $params['direction'] = 'asc';
                                    }
                                    
                                    return route('admin.accounts', $params);
                                }
                                
                                function getSortIcon($column, $currentSort, $currentDirection) {
                                    if ($currentSort !== $column) {
                                        return '<i class="fas fa-sort"></i>';
                                    }
                                    return $currentDirection === 'asc' 
                                        ? '<i class="fas fa-sort-up"></i>' 
                                        : '<i class="fas fa-sort-down"></i>';
                                }
                            @endphp
                            <th class="sortable {{ $currentSort === 'UserID' ? 'active' : '' }}" 
                                onclick="window.location.href='{{ getSortUrl('UserID', $currentSort, $currentDirection) }}'">
                                ACCOUNT ID
                                <span class="sort-icon">{!! getSortIcon('UserID', $currentSort, $currentDirection) !!}</span>
                            </th>
                            <th>EMAIL</th>
                            <th class="d-none d-md-table-cell">EMPLOYEE</th>
                            <th>ROLE</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody id="accountsTableBody">
                        @forelse($accounts as $account)
                        <tr>
                            <td>
                                <strong>{{ $account->UserID }}</strong>
                            </td>
                            <td>
                                <div class="fw-600">{{ $account->Username }}</div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <div class="fw-600">{{ $account->FullName }}</div>
                                <small class="text-muted">
                                    {{ $account->EmployeeID ? str_pad($account->EmployeeID, 3, '0', STR_PAD_LEFT) : 'No Employee Linked' }}
                                </small>
                            </td>
                            <td>
                                <span class="role-badge {{ $account->Role === 'Admin' ? 'role-admin' : 'role-cashier' }}">
                                    {{ $account->Role }}
                                </span>
                            </td>
                            <td>
                                @if($account->Status === 'Active')
                                    <span class="status-badge status-active">Active</span>
                                @elseif($account->Status === 'Inactive')
                                    <span class="status-badge status-inactive">Inactive</span>
                                @else
                                    <span class="status-badge" style="color: #f08a24;">{{ $account->Status }}</span>
                                @endif
                            </td>
                           
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewModal{{ $account->UserID }}" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $account->UserID }}" title="Edit">
                                        <i class="fas fa-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger delete-account-btn" 
                                            data-account-id="{{ $account->UserID }}"
                                            data-account-name="{{ $account->FullName }}"
                                            data-account-email="{{ $account->Username }}"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr id="noAccountsRow">
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                                No accounts found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
                <div class="text-muted">
                    Showing {{ $accounts->firstItem() ? $accounts->firstItem() : 0 }} to {{ $accounts->lastItem() ? $accounts->lastItem() : 0 }} of {{ $accounts->total() }} records
                    @if($accounts->lastPage() > 1)
                        (Page {{ $accounts->currentPage() }} of {{ $accounts->lastPage() }})
                    @endif
                </div>
                
                @if($accounts->hasPages())
                    <nav aria-label="Page navigation">
                        {{ $accounts->withQueryString()->links('pagination::simple-bootstrap-5') }}
                    </nav>
                @endif
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="addAccountModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('admin.accounts.store') }}" method="POST" id="createAccountForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Link to Employee <span class="text-danger">*</span></label>
                                <select class="form-select" name="employee_id" id="employee_id" required>
                                    <option value="">Select Employee</option>
                                    @foreach($allEmployees as $emp)
                                        @php
                                            $hasAccount = in_array($emp->EmployeeID, $employeesWithAccounts);
                                            $middle = $emp->EmployeeMName ? ' ' . $emp->EmployeeMName . ' ' : ' ';
                                            $fullName = $emp->EmployeeFName . $middle . $emp->EmployeeLName;
                                            $empCode = str_pad($emp->EmployeeID, 3, '0', STR_PAD_LEFT);
                                            $role = $emp->Role ?? $emp->role ?? '';
                                        @endphp
                                        <option value="{{ $emp->EmployeeID }}"
                                            data-role="{{ $role }}"
                                            {{ $hasAccount ? 'disabled' : '' }}>
                                            {{ $fullName }} ({{ $empCode }})
                                            @if($hasAccount) - Already has account @endif
                                        </option>
                                    @endforeach
                                </select>
                               
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Detected Role</label>
                                <input type="text" class="form-control readonly-field" id="detected_role_display" readonly placeholder="Select an employee to see role">
                                <input type="hidden" name="role" id="role_hidden">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Email/Username <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" id="account_email" required>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password" required minlength="6">
                                <small class="text-muted">Minimum 6 characters</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Account</button>
                </div>
            </div>
        </form>
    </div>
</div>
@foreach($accounts as $account)
    <div class="modal fade" id="viewModal{{ $account->UserID }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i ></i>Account Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Account ID</label>
                                <input type="text" class="form-control readonly-field" value="{{ $account->UserID }}" readonly>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email/Username</label>
                                <input type="text" class="form-control readonly-field" value="{{ $account->Username }}" readonly>
                            </div>
                        </div>
                        
                        <!-- MODIFIED SECTION: EmployeeID moved to left column, EmployeeName moved to right column -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Employee ID</label>
                                <input type="text" class="form-control readonly-field" value="{{ $account->EmployeeID ? str_pad($account->EmployeeID, 3, '0', STR_PAD_LEFT) : '—' }}" readonly>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Employee Name</label>
                                <input type="text" class="form-control readonly-field" value="{{ $account->FullName }}" readonly>
                            </div>
                        </div>
                        <!-- END MODIFIED SECTION -->
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <input type="text" class="form-control readonly-field" value="{{ $account->Role }}" readonly>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <input type="text" class="form-control readonly-field" value="{{ $account->Status ?? 'Active' }}" readonly>
                                @if($account->EmployeeID)
                                @else
                                    <small class="text-muted">External account (no employee linked).</small>
                                @endif
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Date Created</label>
                                <input type="text" class="form-control readonly-field" value="{{ \Carbon\Carbon::parse($account->created_at)->format('M d, Y H:i') }}" readonly>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Last Updated</label>
                                <input type="text" class="form-control readonly-field" value="{{ \Carbon\Carbon::parse($account->updated_at)->format('M d, Y H:i') }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal{{ $account->UserID }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('admin.accounts.update', $account->UserID) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i ></i>Edit Account</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Email/Username</label>
                                    <input type="email" name="email" class="form-control" value="{{ $account->Username }}" required>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Role</label>
                                    <div class="readonly-field">{{ $account->Role }}</div>
                                    <input type="hidden" name="role" value="{{ $account->Role }}">
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Linked Employee</label>
                                    @if($account->EmployeeID)
                                        <div class="readonly-field">{{ $account->FullName }} ({{ $account->EmployeeID }})</div>
                                        <input type="hidden" name="employee_id" value="{{ $account->EmployeeID }}">
                                    @else
                                        <div class="readonly-field">External Account (No Employee Linked)</div>
                                        <input type="hidden" name="employee_id" value="">
                                    @endif
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Account Status</label>
                                    <div class="readonly-field">{{ $account->Status ?? 'Active' }}</div>
                                    @if($account->EmployeeID)
                                    @else
                                        <small class="text-muted d-block mt-1">
                                            <i class="fas fa-info-circle"></i> 
                                            External account (no employee linked). Status defaults to Active.
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Account</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const contentWrap = document.getElementById('contentWrap');

    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('mobile-open');
        sidebarOverlay.classList.toggle('active');
        document.body.style.overflow = sidebar.classList.contains('mobile-open') ? 'hidden' : '';
    });

    sidebarOverlay.addEventListener('click', function() {
        sidebar.classList.remove('mobile-open');
        sidebarOverlay.classList.remove('active');
        document.body.style.overflow = '';
    });

    document.querySelectorAll('.sidebar .nav-link').forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 992) {
                sidebar.classList.remove('mobile-open');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    });

    const filterToggle = document.getElementById('filterToggle');
    const filterMenu = document.getElementById('filterMenu');
    const activeFilters = document.getElementById('activeFilters');
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const userDropdownToggle = document.getElementById('userDropdownToggle');
    const userDropdownMenu = document.getElementById('userDropdownMenu');
    
    // Handle "All Roles" checkbox behavior
    const roleAllCheckbox = document.getElementById('role-all');
    const roleAdminCheckbox = document.getElementById('role-admin');
    const roleCashierCheckbox = document.getElementById('role-cashier');
    
    if (roleAllCheckbox) {
        roleAllCheckbox.addEventListener('change', function() {
            if (this.checked) {
                roleAdminCheckbox.checked = false;
                roleCashierCheckbox.checked = false;
            }
        });
    }
    
    if (roleAdminCheckbox && roleCashierCheckbox) {
        [roleAdminCheckbox, roleCashierCheckbox].forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    roleAllCheckbox.checked = false;
                }
            });
        });
    }
    
    filterToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        const isVisible = filterMenu.style.display === 'block';
        filterMenu.style.display = isVisible ? 'none' : 'block';
        filterToggle.classList.toggle('active', !isVisible);
    });
    
    userDropdownToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        const isVisible = userDropdownMenu.style.display === 'block';
        userDropdownMenu.style.display = isVisible ? 'none' : 'block';
    });
    
    document.addEventListener('click', function() {
        filterMenu.style.display = 'none';
        filterToggle.classList.remove('active');
        userDropdownMenu.style.display = 'none';
    });
    
    filterMenu.addEventListener('click', function(e) {
        e.stopPropagation();
    });
    
    userDropdownMenu.addEventListener('click', function(e) {
        e.stopPropagation();
    });
    
    // Auto-submit search when user stops typing
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            // Add page=1 parameter when searching to reset to first page
            const pageInput = document.createElement('input');
            pageInput.type = 'hidden';
            pageInput.name = 'page';
            pageInput.value = '1';
            filterForm.appendChild(pageInput);
            filterForm.submit();
        }, 500);
    });
    
    // Apply filters button
    document.getElementById('applyFilters').addEventListener('click', function(e) {
        e.preventDefault();
        filterMenu.style.display = 'none';
        filterToggle.classList.remove('active');
        
        // Reset to page 1 when applying filters
        const pageInput = document.createElement('input');
        pageInput.type = 'hidden';
        pageInput.name = 'page';
        pageInput.value = '1';
        filterForm.appendChild(pageInput);
        
        // Update hidden inputs based on checkbox state
        updateFormInputs();
        filterForm.submit();
    });
    
    // Clear filters button
    document.getElementById('clearFilters').addEventListener('click', function(e) {
        e.preventDefault();
        
        // Clear all checkboxes
        document.querySelectorAll('.filter-option input[type="checkbox"]').forEach(checkbox => {
            checkbox.checked = false;
        });
        
        // Set default values
        document.getElementById('role-all').checked = true;
        document.getElementById('status-active').checked = true;
        document.getElementById('status-inactive').checked = true;
        
        // Clear search
        searchInput.value = '';
        
        // Redirect to base URL without any parameters
        window.location.href = '{{ route("admin.accounts") }}';
    });
    
    // Handle filter tag removal
    document.querySelectorAll('.filter-tag-remove').forEach(button => {
        button.addEventListener('click', function() {
            const filterType = this.getAttribute('data-filter');
            const filterValue = this.getAttribute('data-value');
            removeFilter(filterType, filterValue);
        });
    });
    
    function removeFilter(filterType, filterValue) {
        // Get current URL parameters
        const url = new URL(window.location.href);
        const params = new URLSearchParams(url.search);
        
        if (filterType === 'search') {
            // Remove search parameter
            params.delete('search');
        } else if (filterType === 'role') {
            // Remove specific role from role[] parameters
            const roles = params.getAll('role[]').filter(r => r !== filterValue);
            params.delete('role[]');
            roles.forEach(r => params.append('role[]', r));
        } else if (filterType === 'status') {
            // When removing a status, set to both Active and Inactive
            params.delete('status[]');
            params.append('status[]', 'Active');
            params.append('status[]', 'Inactive');
        }
        
        // Redirect with updated parameters
        url.search = params.toString();
        window.location.href = url.toString();
    }
    
    function updateFormInputs() {
        // Remove existing hidden role and status inputs
        document.querySelectorAll('input[name="role[]"]').forEach(input => input.remove());
        document.querySelectorAll('input[name="status[]"]').forEach(input => input.remove());
        
        // Add role filters (unless "All Roles" is selected)
        if (!roleAllCheckbox.checked) {
            if (roleAdminCheckbox.checked) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'role[]';
                input.value = 'Admin';
                filterForm.appendChild(input);
            }
            if (roleCashierCheckbox.checked) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'role[]';
                input.value = 'Cashier';
                filterForm.appendChild(input);
            }
        }
        
        // Add status filters
        const statusActiveCheckbox = document.getElementById('status-active');
        const statusInactiveCheckbox = document.getElementById('status-inactive');
        
        if (statusActiveCheckbox.checked) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'status[]';
            input.value = 'Active';
            filterForm.appendChild(input);
        }
        if (statusInactiveCheckbox.checked) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'status[]';
            input.value = 'Inactive';
            filterForm.appendChild(input);
        }
    }

    window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    });

    const employeeSelect = document.getElementById('employee_id');
    const detectedRoleDisplay = document.getElementById('detected_role_display');
    const roleHiddenInput = document.getElementById('role_hidden');

    if (employeeSelect && detectedRoleDisplay && roleHiddenInput) {
        employeeSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            
            const role = selectedOption.getAttribute('data-role');
            
            if (role && role.trim() !== '') {
                detectedRoleDisplay.value = role;
                roleHiddenInput.value = role;
            } else if (this.value === '') {
                detectedRoleDisplay.value = '';
                roleHiddenInput.value = '';
                detectedRoleDisplay.placeholder = 'Select an employee to see role';
            } else {
                detectedRoleDisplay.value = 'No role registered';
                roleHiddenInput.value = '';
            }
        });
    }

    const addAccountModal = document.getElementById('addAccountModal');
    const createAccountForm = document.getElementById('createAccountForm');

    if (addAccountModal) {
        addAccountModal.addEventListener('show.bs.modal', function() {
            if (createAccountForm) {
                createAccountForm.reset();
            }
            
            if (employeeSelect) {
                employeeSelect.selectedIndex = 0;
                employeeSelect.dispatchEvent(new Event('change'));
            }
        });
    }

    if (createAccountForm) {
        createAccountForm.addEventListener('submit', function(event) {
            const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
            
            if (!employeeSelect.value) {
                event.preventDefault();
                alert('Please select an employee.');
                employeeSelect.focus();
                return false;
            }
            
            if (selectedOption && selectedOption.disabled) {
                event.preventDefault();
                alert('This employee already has an account. Please select a different employee.');
                employeeSelect.focus();
                return false;
            }

            const selectedRole = roleHiddenInput.value;
            if (!['Cashier', 'Admin'].includes(selectedRole)) {
                event.preventDefault();
                alert('Only Cashier and Admin roles can have accounts. Please select a valid employee.');
                employeeSelect.focus();
                return false;
            }

            return true;
        });
    }

    // Handle delete account with confirmation dialog
    document.querySelectorAll('.delete-account-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const accountId = this.getAttribute('data-account-id');
            const accountName = this.getAttribute('data-account-name');
            const accountEmail = this.getAttribute('data-account-email');
            
            const confirmMessage = `Are you sure you want to PERMANENTLY DELETE this account?\n\n` +
                                 `Account: ${accountName}\n` +
                                 `Email: ${accountEmail}\n\n` +
                                 `WARNING: This action cannot be undone!`;
            
            if (confirm(confirmMessage)) {
                // Create a form and submit it
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `{{ url('admin/accounts') }}/${accountId}`;
                
                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                // Add method spoofing for DELETE
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);
                
                // Append to body and submit
                document.body.appendChild(form);
                form.submit();
            }
        });
    });

    // Display flash messages after page loads
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            setTimeout(function() {
                alert('{{ session('success') }}');
            }, 100);
        @endif

        @if(session('error'))
            setTimeout(function() {
                alert('{{ session('error') }}');
            }, 100);
        @endif
        
        // Show active filters if any are applied
        if (activeFilters.children.length > 0) {
            activeFilters.classList.add('has-filters');
        }
    });
</script>
</body>
</html>