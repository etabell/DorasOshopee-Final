<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Products | Dora's Oshoppe</title>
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

    /* Required field asterisk */
    .form-label.required::after {
      content: " *";
      color: var(--danger-color);
    }

    /* Sidebar */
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

    .sidebar.mobile-open { transform: translateX(0); }
    .brand { 
        display: flex; 
        align-items: center; 
        gap: 10px; 
        margin-bottom: 18px; 
    }
    .brand img { 
        width: 100px; 
        height: 100px;
        object-fit: contain;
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
    .nav.flex-column.ms-3 { 
        border-left: 2px solid #eef2f7; 
        margin-left: 12px !important; 
        padding-left: 8px; 
    }
    .nav.flex-column.ms-3 .nav-link { 
        padding: 10px 12px; 
        font-size: 0.9rem; 
        border-radius: 6px; 
    }

    /* Mobile */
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
        font-size: 1.2rem; 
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
    .sidebar-overlay.active { display: block; }

    /* Content */
    .content-wrap { 
        margin-left: 240px; 
        padding: 28px; 
        transition: all 0.3s ease; 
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

    /* ========== USER SECTION STYLES ========== */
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
    
    /* User dropdown for sign out */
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

    /* ========== SEARCH & FILTER STYLES ========== */
    .search-filter-section {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        justify-content: space-between;
        width: 100%;
    }

    /* Filter container styling */
    .filter-container {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
        width: 100%;
        margin-top: 20px;
    }

    /* Search and filter in one line */
    .search-filter-row {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        flex-wrap: nowrap;
    }

    /* Search input takes available space */
    .search-input {
        flex: 1;
        min-width: 250px;
        max-width: 500px;
    }

    /* Filter dropdown styling */
    .filter-dropdown {
        position: relative;
        flex-shrink: 0;
    }

    /* Filter toggle button */
    .filter-toggle {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.2s ease;
        height: 38px;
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

    /* Filter menu */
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
    
    .filter-option input[type="checkbox"] {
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

    /* Available filter indicator */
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

    /* Table */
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

    /* Sortable table header styles */
    .table th.sortable {
      cursor: pointer;
      user-select: none;
      transition: background-color 0.2s;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .table th.sortable:hover {
      background-color: #f8f9fa;
    }

    .table th.sortable .sort-icon {
      margin-left: auto;
      font-size: 0.85rem;
      display: inline-block;
      transition: color 0.2s;
      flex-shrink: 0;
    }

    .table th.sortable.active .sort-icon {
      color: var(--primary-color);
    }

    .table th.sortable .sort-icon i {
      width: 14px;
      text-align: center;
    }

    .table td { 
        padding: 16px; 
        vertical-align: middle; 
        border-color: #f1f3f4; 
    }
    
    /* Updated status styles to match accounts.blade.php */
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

    /* Products Badge - Same style as dashboard unit-sold-badge */
    .products-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-block;
        background: rgba(59, 49, 131, 0.12);
        color: var(--primary-color);
        border: 1px solid rgba(59, 49, 131, 0.2);
    }

    /* Action buttons styling to match accounts.blade.php */
    .action-buttons {
        display: flex;
        gap: 4px;
        flex-wrap: nowrap;
    }

    .action-buttons .btn {
        padding: 6px 8px;
        font-size: 0.8rem;
    }

    /* Tabs */
    .nav-tabs .nav-link { 
        color: #5b5f72; 
        border: none; 
        padding: 12px 20px; 
        font-weight: 500; 
    }
    .nav-tabs .nav-link.active { 
        color: var(--primary-color); 
        background-color: #efeaff; 
        border-bottom: 2px solid var(--primary-color); 
    }

    /* Button styling to match accounts.blade.php */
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

    /* Modal styling to match accounts.blade.php */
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

    /* Supplier info in select */
    .supplier-option {
        display: flex;
        flex-direction: column;
    }
    .supplier-name {
        font-weight: 500;
    }
    .supplier-info {
        font-size: 0.85em;
        color: #6c757d;
    }

    /* ID info display */
    .id-info {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 10px;
        margin-top: 5px;
    }
    .id-info small {
        font-size: 0.85em;
        color: #6c757d;
    }
    
    /* Alert Styles */
    .alert {
        border: none;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 16px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border-left: 4px solid #28a745;
    }

    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border-left: 4px solid #dc3545;
    }

    .alert-warning {
        background: #fff3cd;
        color: #856404;
        border-left: 4px solid #ffc107;
    }
    
    .alert-info {
        background: #d1ecf1;
        color: #0c5460;
        border-left: 4px solid #17a2b8;
    }
    
    .table td {
        padding: 12px 16px;
        vertical-align: top;
        border-color: #f1f3f4;
    }

    .product-description {
        display: -webkit-box;
        -webkit-line-clamp: 2; 
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        max-height: 2.8em; 
        line-height: 1.4em;
    }

    /* Pagination Styles */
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

    /* Responsive */
    @media (max-width: 991.98px) {
        .sidebar { 
            transform: translateX(-100%); 
            width: 280px; 
            box-shadow: 2px 0 10px rgba(0,0,0,0.1); 
        }
        .sidebar.mobile-open { transform: translateX(0); }
        .sidebar-toggle, .sidebar-overlay { display: block; }
        .content-wrap { 
            margin-left: 0; 
            padding: 70px 16px 16px; 
        }
        .topbar { 
            flex-direction: column; 
            align-items: stretch; 
        }
        .user-section, .filter-container { 
            align-items: stretch; 
            min-width: 100%; 
        }
        .search-input { min-width: 100%; }
        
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

        .action-buttons {
            flex-direction: column;
            gap: 4px;
        }

        .action-buttons .btn {
            padding: 4px 6px;
            font-size: 0.75rem;
        }
    }
    
    @media (max-width: 575.98px) {
        .content-wrap { 
            padding: 70px 8px 8px; 
        }
        .table th, .table td { 
            padding: 10px 6px; 
            font-size: 0.85rem; 
        }
        .action-buttons { 
            flex-direction: column; 
        }
    }

    /* Form label alignment */
    .form-label {
        text-align: left;
    }

    /* Input field alignment */
    .form-control {
        text-align: left;
    }

    /* Readonly field alignment */
    .readonly-field {
        text-align: left !important;
    }
  </style>
</head>
<body>
@php
    // Create empty collection if $recentStock doesn't exist
    $recentStock = $recentStock ?? collect([]);

    // Get employee data
    $user = Auth::user() ?? null;
    $employeeName = 'Admin'; // Default
    $employeeId = null;
    
    if ($user) {
        // Check if user has an employee record
        // Method 1: If user has employee relationship
        if (isset($user->employee) && $user->employee) {
            $employeeName = $user->employee->EmployeeName ?? 
                           ($user->employee->EmployeeFName . ' ' . $user->employee->EmployeeLName) ?? 
                           $user->name;
            $employeeId = $user->employee->EmployeeID ?? null;
        }
        // Method 2: If user has direct employee fields
        elseif (isset($user->EmployeeName)) {
            $employeeName = $user->EmployeeName;
            $employeeId = $user->EmployeeID ?? null;
        }
        // Method 3: Fallback to user's name
        else {
            $employeeName = $user->name ?? 'Admin';
        }
    }
    
    // Get active tab from query parameter, default to 'categories'
    $activeTab = request()->get('tab', 'categories');
@endphp

<!-- Mobile Toggle & Overlay -->
<button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- Sidebar --}}
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <img src="{{ asset('images/logo_.png') }}" alt="Logo">
        <div class="brand-text">
            <div style="font-weight:600">Dora's Oshoppe</div>
            <small> Gift Shop</small>
        </div>
    </div>

    <div class="sidebar-nav">
        <nav class="nav flex-column">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="{{ route('admin.accounts') }}">
                <i class="fas fa-user-circle"></i>
                <span>Accounts</span>
            </a>

            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#recordsSubmenu">
                <i class="fas fa-archive"></i>
                <span>Records</span>
            </a>
            <div class="collapse show" id="recordsSubmenu">
                <div class="nav flex-column ms-3">
                    <a class="nav-link" href="{{ route('admin.supplier') }}">
                        <i class="fas fa-truck"></i>
                        <span>Suppliers</span>
                    </a>
                    <a class="nav-link" href="{{ route('admin.employees') }}">
                        <i class="fas fa-users"></i>
                        <span>Employees</span>
                    </a>
                    <a class="nav-link active" href="{{ route('admin.products') }}">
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

<!-- Main Content -->
<main class="content-wrap" id="contentWrap">
    <!-- Top Header: Title + User (fixed) -->
    <div class="topbar">
      <div class="page-title-section">
        <h4 class="mb-1">Products Management</h4>
      </div>

      <div class="user-section">
        <!-- User Info Section with Dropdown -->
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
            
        
        <!-- Search and Filter Section -->
        <div class="filter-container">
          <div class="search-filter-section">
            <div class="search-filter-row">
              <div class="input-group search-input">
                <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                <input class="form-control" placeholder="Search..." id="searchInput" />
              </div>
              
              <div class="filter-dropdown">
                <button class="filter-toggle" id="filterToggle">
                  <i class="fas fa-filter"></i>
                  <span>Filter</span>
                  <i class="fas fa-chevron-down ms-1" style="font-size: 0.8rem;"></i>
                </button>
                
                <div class="filter-menu" id="filterMenu" style="display: none;">
                  <!-- Category Tab Filters -->
                  <div id="categoryFilters" style="display: none;">
                    <div class="filter-section">
                      <div class="filter-section-title">Filter by Category Name</div>
                      <div class="filter-options">
                        <div class="filter-option">
                          <input type="text" id="categorySearchInput" class="form-control form-control-sm" placeholder="Search category name...">
                        </div>
                      </div>
                    </div>
                    
                    <!-- Action Buttons for Category -->
                    <div class="filter-actions">
                      <button class="btn-apply" id="applyCategoryFilters">Apply Filters</button>
                      <button class="btn-clear" id="clearCategoryFilters">Reset Filters</button>
                    </div>
                  </div>

                  <!-- Products Tab Filters -->
                  <div id="productFilters" style="display: block;">
                    <!-- Category Filter -->
                    <div class="filter-section">
                      <div class="filter-section-title">Filter by Category</div>
                      <div class="filter-options">
                        @foreach($allCategories as $cat)
                        <div class="filter-option">
                          <input type="checkbox" id="cat-{{ $cat->CategoryID }}">
                          <label for="cat-{{ $cat->CategoryID }}">{{ $cat->CategoryName }}</label>
                        </div>
                        @endforeach
                      </div>
                    </div>
                    
                    <!-- Status Filter -->
                    <div class="filter-section">
                      <div class="filter-section-title">Filter by Product Status</div>
                      <div class="filter-options">
                        <div class="filter-option">
                          <input type="checkbox" id="status-active">
                          <label for="status-active">Available</label>
                        </div>
                        <div class="filter-option">
                          <input type="checkbox" id="status-inactive">
                          <label for="status-inactive">Phase Out</label>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Action Buttons for Products -->
                    <div class="filter-actions">
                      <button class="btn-apply" id="applyFilters">Apply Filters</button>
                      <button class="btn-clear" id="clearFilters">Reset Filters</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Available Filters Display -->
          <div class="active-filters" id="activeFilters">
            <!-- Filter tags will be dynamically added here -->
          </div>
        </div>
      </div>
    </div>

    {{-- Success/Error Messages (shown via localhost alert) --}}

  <!-- Tabs -->
  <div class="mb-4">
    <ul class="nav nav-tabs" id="productsTabs" role="tablist">
      <li class="nav-item">
        <button class="nav-link {{ $activeTab === 'categories' ? 'active' : '' }} px-4 py-2 fw-medium" data-bs-toggle="tab" data-bs-target="#categories">
          Categories
        </button>
      </li>
      <li class="nav-item">
        <button class="nav-link {{ $activeTab === 'products' ? 'active' : '' }} px-4 py-2 fw-medium" data-bs-toggle="tab" data-bs-target="#products">
          Products
        </button>
      </li>
    </ul>
  </div>

  <div class="tab-content">
    <!-- Categories Tab -->
    <div class="tab-pane fade {{ $activeTab === 'categories' ? 'show active' : '' }}" id="categories">
      <div class="card table-card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h5 class="card-title mb-0">Product Categories</h5>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="fas fa-plus me-2"></i>New Category
            </button>
          </div>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  @php
                    $currentSort = request('sort', 'CategoryID');
                    $currentDirection = request('direction', 'asc');
                    
                    function getCategorySortUrl($column, $currentSort, $currentDirection) {
                      $params = request()->all();
                      $params['sort'] = $column;
                      $params['tab'] = 'categories';
                      
                      // Toggle direction if clicking the same column
                      if ($currentSort === $column && $currentDirection === 'asc') {
                        $params['direction'] = 'desc';
                      } else {
                        $params['direction'] = 'asc';
                      }
                      
                      return route('admin.products', $params);
                    }
                    
                    function getCategorySortIcon($column, $currentSort, $currentDirection) {
                      if ($currentSort !== $column) {
                        return '<i class="fas fa-sort"></i>';
                      }
                      return $currentDirection === 'asc' 
                        ? '<i class="fas fa-sort-up"></i>' 
                        : '<i class="fas fa-sort-down"></i>';
                    }
                  @endphp
                  <th class="sortable {{ $currentSort === 'CategoryID' ? 'active' : '' }}" 
                      onclick="window.location.href='{{ getCategorySortUrl('CategoryID', $currentSort, $currentDirection) }}'">
                    CATEGORY ID
                    <span class="sort-icon">{!! getCategorySortIcon('CategoryID', $currentSort, $currentDirection) !!}</span>
                  </th>
                  <th>Name</th>
                  <th>Products</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="categoriesTableBody">
                @forelse($categories as $category)
                <tr data-category="{{ $category->CategoryName }}">
                  <td><strong>{{ $category->CategoryID }}</strong></td>
                  <td><div style="font-weight:600">{{ $category->CategoryName }}</div></td>
                  <td><span class="products-badge">{{ $category->products_count ?? 0 }}</span></td>
                  <td>
                    <div class="action-buttons">
                        <button class="btn btn-sm btn-outline-warning edit-category" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editCategoryModal"
                                data-id="{{ $category->CategoryID }}" 
                                data-name="{{ $category->CategoryName }}">
                            <i class="fas fa-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger delete-category" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteCategoryModal"
                                data-id="{{ $category->CategoryID }}" 
                                data-name="{{ $category->CategoryName }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="4" class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                    No categories found.
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          {{-- Category Pagination --}}
          <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
            <div class="text-muted page-info">
              Showing {{ $categories->firstItem() ? $categories->firstItem() : 0 }} to {{ $categories->lastItem() ? $categories->lastItem() : 0 }} of {{ $categories->total() }} records
              @if($categories->lastPage() > 1)
                (Page {{ $categories->currentPage() }} of {{ $categories->lastPage() }})
              @endif
            </div>
            
            @if($categories->hasPages())
              <nav aria-label="Page navigation">
                {{ $categories->appends(array_merge(request()->query(), ['tab' => 'categories']))->links('pagination::simple-bootstrap-5') }}
              </nav>
            @endif
          </div>
        </div>
      </div>
    </div>

    {{-- Products Tab --}}
    <div class="tab-pane fade {{ $activeTab === 'products' ? 'show active' : '' }}" id="products" role="tabpanel">
      {{-- Products Table --}}
      <div class="card table-card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title mb-0">Product List</h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
              <i class="fas fa-plus me-2"></i>New Product
            </button>
          </div>

          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  @php
                    $currentSort = request('sort', 'ProductID');
                    $currentDirection = request('direction', 'asc');
                    
                    function getProductSortUrl($column, $currentSort, $currentDirection) {
                      $params = request()->all();
                      $params['sort'] = $column;
                      $params['tab'] = 'products'; // Ensure we stay on products tab
                      
                      // Toggle direction if clicking the same column
                      if ($currentSort === $column && $currentDirection === 'asc') {
                        $params['direction'] = 'desc';
                      } else {
                        $params['direction'] = 'asc';
                      }
                      
                      return route('admin.products', $params);
                    }
                    
                    function getProductSortIcon($column, $currentSort, $currentDirection) {
                      if ($currentSort !== $column) {
                        return '<i class="fas fa-sort"></i>';
                      }
                      return $currentDirection === 'asc' 
                        ? '<i class="fas fa-sort-up"></i>' 
                        : '<i class="fas fa-sort-down"></i>';
                    }
                  @endphp
                  <th class="sortable {{ $currentSort === 'ProductID' ? 'active' : '' }}" 
                      onclick="window.location.href='{{ getProductSortUrl('ProductID', $currentSort, $currentDirection) }}'">
                    PRODUCT ID
                    <span class="sort-icon">{!! getProductSortIcon('ProductID', $currentSort, $currentDirection) !!}</span>
                  </th>
                  <th>Product Name</th>
                  <th>SKU Number</th>
                  <th>Category</th>
                  <th>Supplier</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="productsTableBody">
                @forelse($products as $product)
                {{-- Check if this is an actual product and not a summary/total object --}}
                @if(!is_string($product) && !is_array($product))
                <tr>
                    <td><strong>{{ $product->ProductID ?? $product->product_id ?? 'N/A' }}</strong></td>
                    <td>
                    <div>
                    <div style="font-weight:600">{{ $product->ProductName ?? $product->product_name ?? 'N/A' }}</div>
                    @if(isset($product->ProductDescription) || isset($product->product_description))
                        @php
                            $description = $product->ProductDescription ?? $product->product_description ?? '';
                            $shortDescription = strlen($description) > 100 ? substr($description, 0, 100) . '...' : $description;
                        @endphp
                        <div class="product-description text-muted small mt-1">
                            {{ $shortDescription }}
                        </div>
                    @endif
                </div>
                </td>
                    <td><strong>{{ $product->SKUNumber ?? $product->sku_number ?? 'N/A' }}</strong></td>
                    <td>
                        <span class="badge bg-light text-dark">{{ $product->category->CategoryName ?? $product->category_name ?? 'Uncategorized' }}</span>
                    </td>
                    <td>
                        @php
                            $supplierId = $product->SupplierID ?? $product->supplier_id ?? null;
                            $supplierName = $product->supplier->SupplierName ?? $product->supplier_name ?? 'N/A';
                        @endphp
                        @if($supplierId)
                            <div><strong>{{ $supplierId }}</strong></div>
                            <small class="text-muted">{{ $supplierName }}</small>
                        @else
                            <small class="text-muted">{{ $supplierName }}</small>
                        @endif
                    </td>
                    <td>
                        @php
                            $status = $product->ProductStatus ?? $product->product_status ?? 'Available';
                        @endphp
                        @if(strtolower($status) === 'phase out')
                        <span class="status-badge status-inactive">Phase Out</span>
                        @else
                        <span class="status-badge status-active">Available</span>
                        @endif
                    </td>
                    <td>
                        <div class="action-buttons">
                            @php
                                $productId = $product->ProductID ?? $product->product_id ?? null;
                                $productName = $product->ProductName ?? $product->product_name ?? '';
                                $productDescription = $product->ProductDescription ?? $product->product_description ?? '';
                                $categoryId = $product->CategoryID ?? $product->category_id ?? '';
                                $supplierId = $product->SupplierID ?? $product->supplier_id ?? '';
                                $skuNumber = $product->SKUNumber ?? $product->sku_number ?? '';
                                $productStatus = $product->ProductStatus ?? $product->product_status ?? 'Available';
                            @endphp
                            
                            @if($productId)
                            <button class="btn btn-sm btn-outline-primary" title="View Details"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#viewProductModal"
                                    data-product-id="{{ $productId }}"
                                    data-product-name="{{ $productName }}"
                                    data-product-description="{{ $productDescription }}"
                                    data-category-id="{{ $categoryId }}"
                                    data-supplier-id="{{ $supplierId }}"
                                    data-sku-number="{{ $skuNumber }}"
                                    data-product-status="{{ $productStatus }}"
                                    data-size="{{ $product->Size ?? $product->size ?? '' }}"
                                    data-stock-qty="{{ $product->StockQty ?? $product->stock_qty ?? '' }}"
                                    data-reorder-level="{{ $product->ReorderLevel ?? $product->reorder_level ?? '' }}"
                                    data-created-at="{{ $product->created_at ?? '' }}"
                                    data-updated-at="{{ $product->updated_at ?? '' }}">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-warning edit-product" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editProductModal"
                                    data-product-id="{{ $productId }}"
                                    data-product-name="{{ $productName }}"
                                    data-product-description="{{ $productDescription }}"
                                    data-category-id="{{ $categoryId }}"
                                    data-supplier-id="{{ $supplierId }}"
                                    data-sku-number="{{ $skuNumber }}"
                                    data-product-status="{{ $productStatus }}">
                                <i class="fas fa-pencil"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endif
                @empty
                <tr>
                  <td colspan="7" class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                    No products found.
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          {{-- Pagination --}}
          <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
            <div class="text-muted page-info">
              Showing {{ $products->firstItem() ? $products->firstItem() : 0 }} to {{ $products->lastItem() ? $products->lastItem() : 0 }} of {{ $products->total() }} records
              @if($products->lastPage() > 1)
                (Page {{ $products->currentPage() }} of {{ $products->lastPage() }})
              @endif
            </div>
            
            @if($products->hasPages())
              <nav aria-label="Page navigation">
                {{ $products->appends(array_merge(request()->query(), ['tab' => 'products']))->links('pagination::simple-bootstrap-5') }}
              </nav>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

{{-- View Product Modal --}}
<div class="modal fade" id="viewProductModal" tabindex="-1" aria-labelledby="viewProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewProductModalLabel">Product Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Product ID</label>
              <input type="text" class="form-control readonly-field" id="view_ProductID" readonly style="background-color: #f8f9fa;">
            </div>
          </div>

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">SKU Number</label>
              <input type="text" class="form-control readonly-field" id="view_SKUNumber" readonly style="background-color: #f8f9fa;">
            </div>
          </div>

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Stock Quantity</label>
              <input type="text" class="form-control readonly-field" id="view_StockQty" readonly style="background-color: #f8f9fa;">
            </div>
          </div>

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Reorder Level</label>
              <input type="text" class="form-control readonly-field" id="view_ReorderLevel" readonly style="background-color: #f8f9fa;">
            </div>
          </div>

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Date Added</label>
              <input type="text" class="form-control readonly-field" id="view_CreatedAt" readonly style="background-color: #f8f9fa;">
            </div>
          </div>

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Last Updated</label>
              <input type="text" class="form-control readonly-field" id="view_UpdatedAt" readonly style="background-color: #f8f9fa;">
            </div>
          </div>

          <div class="col-12">
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea class="form-control readonly-field" id="view_Description" rows="3" readonly style="background-color: #f8f9fa;"></textarea>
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

{{-- Add Product Modal --}}
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <form action="{{ route('admin.products.store') }}" method="POST" id="addProductForm">
          @csrf
          
          <!-- Row 1: Supplier and Category -->
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="SupplierID" class="form-label required">Supplier</label>
                <select class="form-select" id="SupplierID" name="SupplierID" required>
                  <option value="">Select Supplier</option>
                  @foreach($suppliers as $supplier)
                  <option value="{{ $supplier->SupplierID }}">
                    {{ $supplier->SupplierName }}
                    @if($supplier->ContactNumber)
                      ({{ $supplier->ContactNumber }})
                    @endif
                  </option>
                  @endforeach
                </select>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label for="CategoryID" class="form-label required">Category</label>
                <select class="form-select" id="CategoryID" name="CategoryID" required>
                  <option value="">Select Category</option>
                  @foreach($allCategories as $category)
                  <option value="{{ $category->CategoryID }}" data-prefix="{{ $category->CategoryPrefix ?? substr(strtoupper($category->CategoryName), 0, 3) }}">
                    {{ $category->CategoryName }}
                  </option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>

          <!-- Row 2: Product Name and SKU Preview -->
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="ProductName" class="form-label required">Product Name</label>
                <input type="text" class="form-control" id="ProductName" name="ProductName" required
                       placeholder="Enter product name">
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">SKU Number</label>
                <div class="form-control" style="background-color: #f8f9fa;">
                  <div id="skuPreview" class="text-muted">Select a category to preview SKU</div>
                </div>
                <small class="text-muted">Auto-generated based on category</small>
              </div>
            </div>
          </div>

          <!-- Row 3: Description -->
          <div class="row">
            <div class="col-md-12">
              <div class="mb-3">
                <label for="ProductDescription" class="form-label">Description</label>
                <textarea class="form-control" id="ProductDescription" name="ProductDescription" 
                          rows="3" placeholder="Enter product description (optional)"></textarea>
              </div>
            </div>
          </div>

          <!-- Row 4: Status -->
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="ProductStatus" class="form-label required">Status</label>
                <select class="form-select" id="ProductStatus" name="ProductStatus" required>
                  <option value="Available" selected>Available</option>
                  <option value="Phase Out">Phase Out</option>
                </select>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-plus me-2"></i>Create Product
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

{{-- Edit Product Modal --}}
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editProductForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <!-- Row 1: Supplier and Category -->
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="edit_SupplierID" class="form-label required">Supplier</label>
                <select class="form-select" id="edit_SupplierID" name="SupplierID" required>
                  <option value="">Select Supplier</option>
                  @foreach($suppliers as $supplier)
                  <option value="{{ $supplier->SupplierID }}">
                    {{ $supplier->SupplierName }}
                  </option>
                  @endforeach
                </select>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label for="edit_CategoryID" class="form-label required">Category</label>
                <select class="form-select" id="edit_CategoryID" name="CategoryID" required>
                  <option value="">Select Category</option>
                  @foreach($allCategories as $category)
                  <option value="{{ $category->CategoryID }}">{{ $category->CategoryName }}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>

          <!-- Row 2: Product Name and SKU Number -->
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="edit_ProductName" class="form-label required">Product Name</label>
                <input type="text" class="form-control" id="edit_ProductName" name="ProductName" required>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">SKU Number</label>
                <div class="form-control" style="background-color: #f8f9fa;">
                  <strong id="edit_SKUNumber_display"></strong>
                </div>
                <input type="hidden" id="edit_SKUNumber" name="SKUNumber">
              </div>
            </div>
          </div>

          <!-- Row 3: Description -->
          <div class="row">
            <div class="col-md-12">
              <div class="mb-3">
                <label for="edit_ProductDescription" class="form-label">Description</label>
                <textarea class="form-control" id="edit_ProductDescription" name="ProductDescription" rows="3"></textarea>
              </div>
            </div>
          </div>

          <!-- Row 4: Status and Product ID -->
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="edit_ProductStatus" class="form-label required">Status</label>
                <select class="form-select" id="edit_ProductStatus" name="ProductStatus" required>
                  <option value="Available">Available</option>
                  <option value="Phase Out">Phase Out</option>
                </select>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Product ID</label>
                <div class="form-control" style="background-color: #f8f9fa;">
                  <strong id="edit_ProductID_display"></strong>
                </div>
                <input type="hidden" id="edit_ProductID" name="ProductID">
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Product</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Add Category Modal --}}
<div class="modal fade" id="addCategoryModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="{{ route('admin.categories.store') }}" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add New Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label required">Category Name</label>
            <input type="text" name="CategoryName" class="form-control" required 
                   placeholder="e.g., Toys, Gifts, Decorations" value="{{ old('CategoryName') }}">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">
            Create Category
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- Edit Category Modal --}}
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editCategoryForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3">
            <label for="edit_CategoryID" class="form-label">Category ID</label>
            <input type="text" class="form-control" id="edit_CategoryID_display" readonly style="background-color: #f8f9fa; cursor: not-allowed;">
            <input type="hidden" id="edit_CategoryID" name="CategoryID">
          </div>
          <div class="mb-3">
            <label for="edit_CategoryName" class="form-label">Category Name</label>
            <input type="text" class="form-control" id="edit_CategoryName" name="CategoryName" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Category</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Delete Product Confirmation Modal --}}
<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-danger" id="deleteProductModalLabel">Delete Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to <strong>permanently delete</strong> this product?</p>
        <div class="alert alert-danger">
          <strong id="deleteProductName"></strong><br>
          <small id="deleteProductId"></small>
        </div>
        <p class="text-danger"><strong>This action cannot be undone.</strong></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <form id="deleteProductForm" method="POST" style="display: inline;">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">Delete Permanently</button>
        </form>
      </div>
    </div>
  </div>
</div>

{{-- Delete Category Confirmation Modal --}}
<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-danger" id="deleteCategoryModalLabel">Delete Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to <strong>permanently delete</strong> this category?</p>
        <div class="alert alert-danger">
          <strong id="deleteCategoryName"></strong>
        </div>
        <p class="text-danger"><strong>This action cannot be undone.</strong></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <form id="deleteCategoryForm" method="POST" style="display: inline;">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">Delete Permanently</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sidebar toggle for mobile
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('mobile-open');
            sidebarOverlay.classList.toggle('active');
        });
    }
    
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
        });
    }
    
    // User dropdown functionality
    document.getElementById('userDropdownToggle')?.addEventListener('click', function(e) {
        e.stopPropagation();
        const menu = document.getElementById('userDropdownMenu');
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function() {
        document.getElementById('userDropdownMenu').style.display = 'none';
    });

    // ========== TAB-AWARE FILTER DROPDOWN ==========
    const filterToggle = document.getElementById('filterToggle');
    const filterMenu = document.getElementById('filterMenu');
    const activeFilters = document.getElementById('activeFilters');
    const searchInput = document.getElementById('searchInput');
    const categorySearchInput = document.getElementById('categorySearchInput');
    const categoryFilters = document.getElementById('categoryFilters');
    const productFilters = document.getElementById('productFilters');
    const productsTabs = document.querySelectorAll('#productsTabs .nav-link');
    
    let currentTab = getActiveTab();
    
    function getActiveTab() {
        const activeButton = document.querySelector('#productsTabs .nav-link.active');
        if (!activeButton) return 'products';
        const text = activeButton.textContent.trim().toLowerCase();
        return text.includes('categor') ? 'categories' : 'products';
    }
    
    function updateFilterDisplay() {
        currentTab = getActiveTab();
        if (currentTab === 'categories') {
            categoryFilters.style.display = 'block';
            productFilters.style.display = 'none';
            searchInput.placeholder = 'Search categories...';
            // Hide filter button for categories tab
            document.querySelector('.filter-dropdown').style.display = 'none';
            // Restore category search from URL
            const params = new URLSearchParams(window.location.search);
            if (params.has('search')) {
                categorySearchInput.value = params.get('search');
                searchInput.value = params.get('search');
            }
        } else {
            categoryFilters.style.display = 'none';
            productFilters.style.display = 'block';
            searchInput.placeholder = 'Search products...';
            // Show filter button for products tab
            document.querySelector('.filter-dropdown').style.display = 'block';
            // Restore product search from URL
            const params = new URLSearchParams(window.location.search);
            if (params.has('search')) {
                searchInput.value = params.get('search');
            }
        }
    }
    
    // Listen for tab changes
    productsTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            setTimeout(updateFilterDisplay, 100);
        });
        
        // Also listen for shown.bs.tab Bootstrap event
        tab.addEventListener('shown.bs.tab', function() {
            updateFilterDisplay();
        });
    });
    
    // Filter toggle
    filterToggle?.addEventListener('click', function(e) {
        e.stopPropagation();
        const isVisible = filterMenu.style.display === 'block';
        filterMenu.style.display = isVisible ? 'none' : 'block';
        filterToggle.classList.toggle('active', !isVisible);
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function() {
        filterMenu.style.display = 'none';
        filterToggle.classList.remove('active');
    });
    
    // Prevent closing when clicking inside the filter menu
    filterMenu?.addEventListener('click', function(e) {
        e.stopPropagation();
    });
    
    // Sync search inputs between tabs
    searchInput?.addEventListener('input', function() {
        // Sync to category search input
        categorySearchInput.value = this.value;
    });
    
    categorySearchInput?.addEventListener('input', function() {
        // Sync to main search input
        searchInput.value = this.value;
    });
    
    // Real-time search removed - users must click Apply button
    searchInput?.addEventListener('keypress', function(e) {
        // Allow Enter key to submit
        if (e.key === 'Enter') {
            e.preventDefault();
            submitFilters();
        }
    });
    
    // Category search input listener - allow Enter key
    categorySearchInput?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            submitFilters();
        }
    });
    
    // Apply filters - Products Tab
    document.getElementById('applyFilters')?.addEventListener('click', function(e) {
        e.preventDefault();
        filterMenu.style.display = 'none';
        filterToggle.classList.remove('active');
        submitFilters();
    });
    
    // Clear filters - Products Tab
    document.getElementById('clearFilters')?.addEventListener('click', function(e) {
        e.preventDefault();
        // Clear all checkboxes
        document.querySelectorAll('#productFilters input[type="checkbox"]').forEach(checkbox => {
            checkbox.checked = false;
        });
        
        // Set all status to checked (default to showing all statuses)
        document.getElementById('status-active').checked = true;
        document.getElementById('status-inactive').checked = true;
        
        // Clear search
        searchInput.value = '';
        
        submitFilters();
    });
    
    // Apply filters - Categories Tab
    document.getElementById('applyCategoryFilters')?.addEventListener('click', function(e) {
        e.preventDefault();
        filterMenu.style.display = 'none';
        filterToggle.classList.remove('active');
        submitFilters();
    });
    
    // Clear filters - Categories Tab
    document.getElementById('clearCategoryFilters')?.addEventListener('click', function(e) {
        e.preventDefault();
        // Clear search
        categorySearchInput.value = '';
        searchInput.value = '';
        
        submitFilters();
    });
    
    function submitFilters() {
        // Build query parameters
        const params = new URLSearchParams();
        
        // Determine active tab
        const activeTab = getActiveTab();
        params.append('tab', activeTab);
        
        // Add search parameter based on active tab
        const searchValue = activeTab === 'categories' ? categorySearchInput.value.trim() : searchInput.value.trim();
        if (searchValue) {
            params.append('search', searchValue);
        }
        
        // Add filters based on active tab
        if (activeTab === 'products') {
            // Add category filters
            @foreach($allCategories as $cat)
                if (document.getElementById('cat-{{ $cat->CategoryID }}')?.checked) {
                    params.append('category[]', '{{ $cat->CategoryID }}');
                }
            @endforeach
            
            // Add status filters
            if (document.getElementById('status-active')?.checked) {
                params.append('status[]', 'Available');
            }
            if (document.getElementById('status-inactive')?.checked) {
                params.append('status[]', 'Phase Out');
            }
        }
        
        // Redirect with query parameters
        window.location.href = '{{ route("admin.products") }}' + (params.toString() ? '?' + params.toString() : '');
    }
    
    // Restore filter state from URL parameters on page load
    function restoreFilterState() {
        const params = new URLSearchParams(window.location.search);
        const activeTab = getActiveTab();
        
        // Restore search based on active tab
        const searchValue = params.get('search');
        if (searchValue) {
            searchInput.value = searchValue;
            if (activeTab === 'categories') {
                categorySearchInput.value = searchValue;
            }
        }
        
        if (activeTab === 'products') {
            // Restore category filters
            const categories = params.getAll('category[]');
            if (categories.length > 0) {
                categories.forEach(catId => {
                    const elem = document.getElementById(`cat-${catId}`);
                    if (elem) elem.checked = true;
                });
            }
            
            // Restore status filters - default to both if no params
            const statuses = params.getAll('status[]');
            if (statuses.length > 0) {
                document.getElementById('status-active').checked = statuses.includes('Available');
                document.getElementById('status-inactive').checked = statuses.includes('Phase Out');
            } else {
                // Default: show all statuses
                document.getElementById('status-active').checked = true;
                document.getElementById('status-inactive').checked = true;
            }
        }
        
        // Update active filters display
        updateActiveFiltersFromURL();
    }
    
    function updateActiveFiltersFromURL() {
        const params = new URLSearchParams(window.location.search);
        const activeTab = getActiveTab();
        activeFilters.innerHTML = '';
        
        // Check if we have any filters
        const hasSearch = params.has('search');
        const categories = params.getAll('category[]');
        const statuses = params.getAll('status[]');
        
        let hasFilters = false;
        
        if (activeTab === 'products') {
            const hasCustomCategories = categories.length > 0 && categories.length < {{ count($allCategories) }};
            const hasCustomStatus = statuses.length > 0 && statuses.length < 2;
            
            if (!hasSearch && !hasCustomCategories && !hasCustomStatus) {
                activeFilters.classList.remove('has-filters');
                return;
            }
            
            hasFilters = true;
            
            // Add search filter tag
            if (hasSearch) {
                const searchTag = createFilterTag(`Search: ${params.get('search')}`, 'search');
                activeFilters.appendChild(searchTag);
            }
            
            // Add category filter tags
            if (hasCustomCategories) {
                categories.forEach(catId => {
                    const catName = document.querySelector(`#cat-${catId} + label`)?.textContent || catId;
                    const categoryTag = createFilterTag(`Category: ${catName}`, `category-${catId}`);
                    activeFilters.appendChild(categoryTag);
                });
            }
            
            // Add status filter tags
            if (hasCustomStatus) {
                statuses.forEach(status => {
                    const statusTag = createFilterTag(`Status: ${status}`, `status-${status.toLowerCase()}`);
                    activeFilters.appendChild(statusTag);
                });
            }
        } else {
            // Categories tab - show search indicator if there's a search
            if (!hasSearch) {
                activeFilters.classList.remove('has-filters');
                return;
            }
            hasFilters = true;
            // Show search filter tag for categories
            if (hasSearch) {
                const searchTag = createFilterTag(`Search: ${params.get('search')}`, 'search');
                activeFilters.appendChild(searchTag);
            }
        }
        
        if (hasFilters) {
            activeFilters.classList.add('has-filters');
        }
    }
    
    function createFilterTag(text, filterType) {
        const tag = document.createElement('div');
        tag.className = 'filter-tag';
        
        const span = document.createElement('span');
        span.textContent = text;
        
        const removeBtn = document.createElement('button');
        removeBtn.className = 'filter-tag-remove';
        removeBtn.setAttribute('data-filter', filterType);
        removeBtn.innerHTML = '×';
        removeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            removeFilter(filterType);
        });
        
        tag.appendChild(span);
        tag.appendChild(removeBtn);
        
        return tag;
    }
    
    function removeFilter(filterType) {
        const params = new URLSearchParams(window.location.search);
        
        if (filterType === 'search') {
            params.delete('search');
        } else if (filterType.startsWith('category-')) {
            const catId = filterType.replace('category-', '');
            const categories = params.getAll('category[]').filter(c => c !== catId);
            
            // Remove all category params and re-add without the removed one
            params.delete('category[]');
            categories.forEach(c => params.append('category[]', c));
            
            // If no categories selected, clear category filter (means all)
            if (categories.length === 0) {
                params.delete('category[]');
            }
        } else if (filterType.startsWith('status-')) {
            const statusName = filterType.replace('status-', '').charAt(0).toUpperCase() + 
                             filterType.replace('status-', '').slice(1);
            const statuses = params.getAll('status[]').filter(s => s !== statusName);
            
            // Remove all status params and re-add without the removed one
            params.delete('status[]');
            statuses.forEach(s => params.append('status[]', s));
            
            // If no statuses selected, clear the status filter (means all)
            if (statuses.length === 0) {
                params.delete('status[]');
            }
        }
        
        // Redirect with updated parameters
        window.location.href = '{{ route("admin.products") }}' + (params.toString() ? '?' + params.toString() : '');
    }
    
    // Initialize filter state on page load
    updateFilterDisplay();
    restoreFilterState();
    
    // View Product Modal
    const viewProductButtons = document.querySelectorAll('[data-bs-target="#viewProductModal"]');
    viewProductButtons.forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('view_ProductID').value = this.dataset.productId;
            document.getElementById('view_SKUNumber').value = this.dataset.skuNumber;
            document.getElementById('view_Description').value = this.dataset.productDescription || '';
            
            // Set additional fields
            document.getElementById('view_StockQty').value = this.dataset.stockQty || '';
            document.getElementById('view_ReorderLevel').value = this.dataset.reorderLevel || '';
            document.getElementById('view_CreatedAt').value = this.dataset.createdAt || '';
            document.getElementById('view_UpdatedAt').value = this.dataset.updatedAt || '';
        });
    });
    
    // Edit Product Modal
    const editProductButtons = document.querySelectorAll('.edit-product');
    editProductButtons.forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('editProductForm');
            form.action = `/admin/products/${this.dataset.productId}`;
            
            document.getElementById('edit_ProductID').value = this.dataset.productId;
            document.getElementById('edit_ProductID_display').textContent = this.dataset.productId;
            document.getElementById('edit_ProductName').value = this.dataset.productName;
            document.getElementById('edit_ProductDescription').value = this.dataset.productDescription || '';
            document.getElementById('edit_CategoryID').value = this.dataset.categoryId || '';
            document.getElementById('edit_SupplierID').value = this.dataset.supplierId || '';
            document.getElementById('edit_SKUNumber').value = this.dataset.skuNumber;
            document.getElementById('edit_SKUNumber_display').textContent = this.dataset.skuNumber;
            document.getElementById('edit_ProductStatus').value = this.dataset.productStatus;
        });
    });
    
    // Delete Product Modal
    const deleteProductButtons = document.querySelectorAll('.delete-product');
    deleteProductButtons.forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('deleteProductForm');
            form.action = `/admin/products/${this.dataset.productId}`;
            document.getElementById('deleteProductName').textContent = this.dataset.productName;
            document.getElementById('deleteProductId').textContent = this.dataset.productId;
        });
    });
    
    // Edit Category Modal
    const editCategoryButtons = document.querySelectorAll('.edit-category');
    editCategoryButtons.forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('editCategoryForm');
            form.action = `/admin/categories/${this.dataset.id}`;
            
            document.getElementById('edit_CategoryID').value = this.dataset.id;
            document.getElementById('edit_CategoryID_display').value = this.dataset.id;
            document.getElementById('edit_CategoryName').value = this.dataset.name;
        });
    });
    
    // Delete Category Modal
    const deleteCategoryButtons = document.querySelectorAll('.delete-category');
    deleteCategoryButtons.forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('deleteCategoryForm');
            form.action = `/admin/categories/${this.dataset.id}`;
            document.getElementById('deleteCategoryName').textContent = this.dataset.name;
        });
    });
    
    // SKU Preview functionality
    document.getElementById('CategoryID')?.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const prefix = selected.dataset.prefix || selected.text.substring(0,3).toUpperCase();
        document.getElementById('skuPreview').textContent = prefix + 'XXXX';
    });
    
    // Display flash messages after page loads (localhost alert style)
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

    @if(session('warning'))
        setTimeout(function() {
            alert('{{ session('warning') }}');
        }, 100);
    @endif

    @if(session('info'))
        setTimeout(function() {
            alert('{{ session('info') }}');
        }, 100);
    @endif
});
</script>
</body>
</html>