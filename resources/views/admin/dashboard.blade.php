<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard | Dora's Oshoppe</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --sidebar-width: 240px;
      --primary-color: #3b3183;
      --primary-light: #efeaff;
      --secondary-color: #6c757d;
      --success-color: #23b07a;
      --danger-color: #e05252;
      --warning-color: #f08a24;
      --info-color: #17a2b8;
      --light-bg: #f5f7fb;
      --card-shadow: 0 2px 4px rgba(0,0,0,0.04);
    }
    
    body { 
      font-family: 'Poppins', sans-serif; 
      background: var(--light-bg);
      margin: 0;
      padding: 0;
      height: 100vh;
      overflow-x: hidden;
    }
    
    /* ===== SIDEBAR STYLES ===== */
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
      padding: 12px 0;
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
      margin-bottom: 5px;
    }

    .sidebar .nav-link.active { 
      background: var(--primary-light); 
      color: var(--primary-color); 
      font-weight: 600; 
    }

    .sidebar .nav-link:hover:not(.active) { 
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
    
    /* ===== MAIN CONTENT STYLES ===== */
    .content-wrap { 
      margin-left: 240px; 
      transition: all 0.3s ease;
      height: 100vh;
      overflow-y: auto;
      background: var(--light-bg);
    }

    .content-wrap.expanded {
      margin-left: 0;
    }

    /* ===== TOPBAR STYLES ===== */
    .topbar { 
      background: var(--light-bg);
      display: flex; 
      align-items: flex-start; 
      justify-content: space-between; 
      margin-bottom: 22px; 
      flex-wrap: wrap;
      padding: 28px 28px 0 28px;
      position: sticky;
      top: 0;
      z-index: 100;
      gap: 20px;
    }

    .page-header-container {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      width: 100%;
      flex-wrap: wrap;
      gap: 20px;
    }

    .page-title-section {
      flex: 1;
      min-width: 300px;
    }

    .user-section {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 16px;
      min-width: 300px;
      width: auto;
      max-width: 800px;
      margin-left: auto;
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
      border: 2px solid var(--primary-light);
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

    .main-content {
      padding: 0 28px 28px 28px;
    }

    .date-filter-section {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
      justify-content: space-between;
      width: 100%;
      margin-top: 20px;
    }

    input[type="date"]::-webkit-calendar-picker-indicator {
      opacity: 0;
      cursor: pointer;
    }

    /* Date picker styling */
    .date-picker-container {
      flex-shrink: 0;
      position: relative;
    }

    .date-picker-container .input-group {
      width: auto;
      min-width: 220px;
    }

    .date-picker-container .form-control {
      width: 170px;
      padding-right: 40px;
      border: 1px solid #dee2e6;
      border-radius: 8px;
      font-size: 0.9rem;
    }

    .date-picker-container .input-group-text {
      background: var(--primary-color);
      border-color: var(--primary-color);
      color: white;
      cursor: pointer;
      transition: all 0.2s;
    }

    .date-picker-container .input-group-text:hover {
      background: #2a2462;
      border-color: #2a2462;
    }

    /* ===== STATS CARDS ===== */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card { 
      border-radius: 12px; 
      transition: all 0.3s ease;
      border: none;
      box-shadow: var(--card-shadow);
      cursor: pointer;
      position: relative;
      overflow: hidden;
      text-decoration: none !important;
      color: inherit !important;
      display: block;
      background: white;
      height: 100%;
    }
    
    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0,0,0,0.1);
      color: inherit !important;
    }
    
    .stat-icon { 
      width: 44px; 
      height: 44px; 
      border-radius: 10px; 
      display: flex; 
      align-items: center; 
      justify-content: center; 
      flex-shrink: 0;
      font-size: 1.1rem;
    }
    
    .icon-primary,
    .icon-success,
    .icon-warning,
    .icon-danger,
    .icon-info {
      background: rgba(59, 49, 131, 0.12);
      color: var(--primary-color);
    }
    
    .card-small { 
      border-radius: 12px; 
      height: 100%;
      border: none;
      box-shadow: var(--card-shadow);
      background: white;
    }
    
    /* Chart containers */
    .chart-container {
      position: relative;
      height: 250px;
      width: 100%;
      margin: 0 auto;
    }
    
    /* ===== MOBILE MENU ===== */
    .mobile-menu-toggle {
      display: none;
      position: fixed;
      top: 20px;
      left: 20px;
      z-index: 1001;
      background: var(--primary-color);
      color: white;
      border: none;
      border-radius: 8px;
      padding: 10px 12px;
      font-size: 1.2rem;
      box-shadow: 0 4px 12px rgba(59, 49, 131, 0.2);
      transition: all 0.3s;
    }

    .mobile-menu-toggle:hover {
      background: #2a2462;
      transform: scale(1.05);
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
    
    /* ===== SCROLLBAR STYLING ===== */
    .content-wrap::-webkit-scrollbar {
      width: 8px;
    }
    
    .content-wrap::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 10px;
    }
    
    .content-wrap::-webkit-scrollbar-thumb {
      background: #c1c1c1;
      border-radius: 10px;
    }
    
    .content-wrap::-webkit-scrollbar-thumb:hover {
      background: #a8a8a8;
    }
    
    /* Tables */
    .data-table {
      width: 100%;
      font-size: 0.9rem;
    }
    
    .data-table th {
      font-weight: 600;
      color: #5b5f72;
      padding: 12px 8px;
      border-bottom: 2px solid #eef2f7;
      text-align: left;
    }
    
    .data-table td {
      padding: 12px 8px;
      border-bottom: 1px solid #eef2f7;
      vertical-align: middle;
    }
    
    .data-table tr:hover {
      background-color: #f8f9fa;
    }
    
    /* Badges */
    .status-badge {
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
      display: inline-block;
    }
    
    .badge-success { background: rgba(35, 176, 122, 0.12); color: var(--success-color); }
    .badge-warning { background: rgba(240, 138, 36, 0.12); color: var(--warning-color); }
    .badge-danger { background: rgba(224, 82, 82, 0.12); color: var(--danger-color); }
    .badge-info { background: rgba(23, 162, 184, 0.12); color: var(--info-color); }
    .badge-primary { background: rgba(59, 49, 131, 0.12); color: var(--primary-color); }
    
    /* Unit Sold Badge - Updated to match theme color */
    .unit-sold-badge {
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
      display: inline-block;
      background: rgba(59, 49, 131, 0.12);
      color: var(--primary-color);
      border: 1px solid rgba(59, 49, 131, 0.2);
    }
    
    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 1200px) {
      .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      }
    }
    
    @media (max-width: 992px) {
      .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        z-index: 1000;
        width: 280px;
        max-width: 280px;
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
      }
      
      .sidebar.mobile-open {
        transform: translateX(0);
      }
      
      .content-wrap {
        margin-left: 0;
        padding-top: 80px;
      }
      
      .mobile-menu-toggle {
        display: flex;
      }
      
      .topbar {
        padding: 20px 16px 0 16px;
        flex-direction: column;
        align-items: stretch;
      }
      
      .page-header-container {
        flex-direction: column;
        align-items: stretch;
      }
      
      .user-section {
        align-items: flex-start;
        min-width: 100%;
        margin-left: 0;
      }
      
      .user-dropdown-menu {
        right: auto;
        left: 0;
      }
      
      .date-filter-container {
        align-items: stretch;
      }
      
      .date-picker-container .input-group {
        width: 100%;
      }
      
      .date-picker-container .form-control {
        width: 100%;
      }

      .main-content {
        padding: 0 16px 16px 16px;
      }
    }
    
    @media (max-width: 768px) {
      .stats-grid {
        grid-template-columns: 1fr;
        gap: 15px;
      }
      
      .chart-container {
        height: 220px;
      }
      
      .topbar {
        margin-bottom: 16px;
        padding: 20px 12px 0 12px;
      }

      .date-filter-section {
        flex-direction: column;
        gap: 15px;
      }

      .date-picker-container {
        width: 100%;
      }

      .main-content {
        padding: 0 12px 12px 12px;
      }
    }
    
    @media (max-width: 576px) {
      h4 {
        font-size: 1.3rem;
      }
      
      .user-info {
        flex-direction: column;
        text-align: center;
        gap: 8px;
      }
      
      .user-details {
        align-items: center;
      }

      .topbar {
        padding: 20px 8px 0 8px;
      }

      .main-content {
        padding: 0 8px 8px 8px;
      }
      
      .chart-container {
        height: 200px;
      }
      
      .card-small {
        padding: 15px;
      }
    }
    
    /* ===== LOADING STATES ===== */
    .loading {
      position: relative;
      overflow: hidden;
    }
    
    .loading::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
      animation: loading 1.5s infinite;
    }
    
    @keyframes loading {
      0% { left: -100%; }
      100% { left: 100%; }
    }
  </style>
</head>
<body>
@php
    // Get employee data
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
    
    // Set default date
    $today = date('Y-m-d');
@endphp

<!-- Mobile Menu Toggle -->
<button class="mobile-menu-toggle" id="mobileMenuToggle">
  <i class="fas fa-bars"></i>
</button>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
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
          <a class="nav-link active" href="{{ route('admin.dashboard') }}">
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

<!-- Main Content -->
<main class="content-wrap" id="contentWrap">
  <!-- Topbar -->
  <div class="topbar">
    <div class="page-header-container">
      <div class="page-title-section">
        <h4 class="mb-1">Dashboard</h4>
        <p class="text-muted mb-0">Overview of your Inventory and Sales</p>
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
        
        <div class="date-filter-container">
          <div class="date-filter-section">
            <!-- Date Picker Only -->
            <div class="date-picker-container">
              <div class="input-group">
                <input type="date" class="form-control" id="dateFilter" value="{{ $today }}">
                <span class="input-group-text" id="calendarTrigger">
                  <i class="fas fa-calendar-alt"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content Area -->
  <div class="main-content">
    <!-- Stats Cards - Updated to match picture -->
    <div class="row g-3 mb-4">
      <!-- Total Products -->
      <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.products') }}" class="stat-card">
          <div class="card p-3 card-small">
            <div class="d-flex">
              <div class="stat-icon me-3 icon-primary">
                <i class="fas fa-box"></i>
              </div>
              <div class="flex-fill d-flex flex-column">
                <small class="text-muted">Total Products</small>
                <div class="mt-auto text-end" style="font-weight:700; font-size:20px;" id="totalProducts">
                  {{ $stats['totalProducts'] ?? 0 }}
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Stock Out Today -->
      <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.pullout') }}" class="stat-card">
          <div class="card p-3 card-small">
            <div class="d-flex">
              <div class="stat-icon me-3 icon-info">
                <i class="fas fa-arrow-up"></i>
              </div>
              <div class="flex-fill d-flex flex-column">
                <small class="text-muted">Stock Out Today</small>
                <div class="mt-auto text-end" style="font-weight:700; font-size:20px;" id="stockOutToday">
                  {{ $stats['stockOutToday'] ?? 0 }}
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Products Near Expiry -->
      <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.products') }}?filter=near_expiry" class="stat-card">
          <div class="card p-3 card-small">
            <div class="d-flex">
              <div class="stat-icon me-3 icon-warning">
                <i class="fas fa-clock"></i>
              </div>
              <div class="flex-fill d-flex flex-column">
                <small class="text-muted">Products Near Expiry</small>
                <div class="mt-auto text-end" style="font-weight:700; font-size:20px;" id="nearExpiry">
                  {{ $stats['nearExpiry'] ?? 0 }}
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Low Stock Items -->
      <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.products') }}?filter=low_stock" class="stat-card">
          <div class="card p-3 card-small">
            <div class="d-flex">
              <div class="stat-icon me-3 icon-danger">
                <i class="fas fa-exclamation-triangle"></i>
              </div>
              <div class="flex-fill d-flex flex-column">
                <small class="text-muted">Low Stock Items</small>
                <div class="mt-auto text-end" style="font-weight:700; font-size:20px;" id="lowStock">
                  {{ $stats['lowStock'] ?? 0 }}
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>

    <!-- Charts and Tables - Updated layout to match picture -->
    <div class="row g-3">
      <!-- Stock Movement Chart -->
      <div class="col-lg-6">
        <div class="card p-3 card-small">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong>Stock Movement</strong>
            <small class="text-muted" id="trendPeriod">Last 7 Days</small>
          </div>
          <div class="chart-container">
            <canvas id="trendChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Sales by Category Chart -->
      <div class="col-lg-6">
        <div class="card p-3 card-small">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong>Sales by Category</strong>
            <small class="text-muted" id="categoryPeriod">This Month</small>
          </div>
          <div class="chart-container">
            <canvas id="categoryChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Top Moving Products -->
      <div class="col-lg-8">
        <div class="card p-3 card-small">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong>Top Moving Products</strong>
            <small class="text-muted" id="topProductsPeriod">This Week</small>
          </div>
          <div class="table-responsive">
            <table class="table data-table">
              <thead>
                <tr>
                  <th>Product</th>
                  <th>Category</th>
                  <th class="text-end">Units Sold</th>
                  <th class="text-end">Stock</th>
                </tr>
              </thead>
              <tbody id="topProductsList">
                @if(isset($topProducts) && count($topProducts) > 0)
                  @foreach($topProducts as $index => $product)
                  @php
                    if (is_object($product)) {
                      $productName = $product->ProductName ?? 'N/A';
                      $sku = $product->SKUNumber ?? 'N/A';
                      $category = $product->CategoryName ?? ($product->category->CategoryName ?? 'N/A');
                      $totalSold = $product->total_sold ?? 0;
                      $stockQty = $product->StockQty ?? 0;
                    } else {
                      $productName = $product['name'] ?? 'N/A';
                      $sku = $product['sku'] ?? 'N/A';
                      $category = $product['category'] ?? 'N/A';
                      $totalSold = $product['sold'] ?? 0;
                      $stockQty = $product['stock'] ?? 0;
                    }
                    
                    $stockClass = 'badge-success';
                    if($stockQty <= 10) {
                      $stockClass = 'badge-danger';
                    } elseif($stockQty <= 20) {
                      $stockClass = 'badge-warning';
                    }
                  @endphp
                  <tr>
                    <td>
                      <div style="font-weight:600">{{ $productName }}</div>
                      <small class="text-muted">SKU: {{ $sku }}</small>
                    </td>
                    <td>{{ $category }}</td>
                    <td class="text-end">
                      <span class="unit-sold-badge">{{ $totalSold }}</span>
                    </td>
                    <td class="text-end">
                      <span class="status-badge {{ $stockClass }}">{{ $stockQty }}</span>
                    </td>
                  </tr>
                  @endforeach
                @else
                  <tr>
                    <td colspan="4" class="text-center py-4">
                      <div class="text-muted">
                        <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                        No sales data available
                      </div>
                    </td>
                  </tr>
                @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Inventory Status -->
      <div class="col-lg-4">
        <div class="card p-3 card-small">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong>Inventory Status</strong>
            <small class="text-muted">Current</small>
          </div>
          <div class="chart-container">
            <canvas id="inventoryChart"></canvas>
          </div>
          <div class="row mt-3 text-center">
            <div class="col-4">
              <div class="text-success fw-bold" id="healthyStockCount">{{ $stats['healthyStock'] ?? 0 }}</div>
              <small class="text-muted">Healthy</small>
            </div>
            <div class="col-4">
              <div class="text-warning fw-bold" id="warningStockCount">{{ $stats['warningStock'] ?? 0 }}</div>
              <small class="text-muted">Low</small>
            </div>
            <div class="col-4">
              <div class="text-danger fw-bold" id="criticalStockCount">{{ $stats['criticalStock'] ?? 0 }}</div>
              <small class="text-muted">Critical</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- JavaScript Libraries -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Dashboard JavaScript -->
<script>
  // Dashboard Configuration
  const dashboardConfig = {
    apiUrl: "{{ route('admin.dashboard.data') }}",
    debugUrl: "/admin/dashboard/debug",
    currentDate: "{{ $today }}"
  };

  // Chart Instances
  let trendChart = null;
  let inventoryChart = null;
  let categoryChart = null;

  // Initialize Dashboard
  document.addEventListener('DOMContentLoaded', function() {
    initializeDashboard();
    loadDashboardData();
    
    // Auto-refresh every 5 minutes
    setInterval(loadDashboardData, 5 * 60 * 1000);
  });

  // Initialize Dashboard Components
  function initializeDashboard() {
    initSidebar();
    initUserDropdown();
    initDateFilter();
    createPlaceholderCharts();
  }

  // Sidebar Functionality
  function initSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    mobileMenuToggle.addEventListener('click', function() {
      sidebar.classList.toggle('mobile-open');
      sidebarOverlay.classList.toggle('active');
      document.body.style.overflow = sidebar.classList.contains('mobile-open') ? 'hidden' : '';
    });

    sidebarOverlay.addEventListener('click', function() {
      sidebar.classList.remove('mobile-open');
      sidebarOverlay.classList.remove('active');
      document.body.style.overflow = '';
    });

    // Close sidebar on mobile when clicking nav links
    document.querySelectorAll('.sidebar .nav-link').forEach(link => {
      link.addEventListener('click', function() {
        if (window.innerWidth < 992) {
          sidebar.classList.remove('mobile-open');
          sidebarOverlay.classList.remove('active');
          document.body.style.overflow = '';
        }
      });
    });

    // Handle window resize
    window.addEventListener('resize', function() {
      if (window.innerWidth >= 992) {
        sidebar.classList.remove('mobile-open');
        sidebarOverlay.classList.remove('active');
        document.body.style.overflow = '';
      }
    });
  }

  // User Dropdown Functionality
  function initUserDropdown() {
    const userDropdownToggle = document.getElementById('userDropdownToggle');
    const userDropdownMenu = document.getElementById('userDropdownMenu');
    
    if (!userDropdownToggle || !userDropdownMenu) return;
    
    userDropdownToggle.addEventListener('click', function(e) {
      e.stopPropagation();
      const isVisible = userDropdownMenu.style.display === 'block';
      userDropdownMenu.style.display = isVisible ? 'none' : 'block';
    });
    
    document.addEventListener('click', function() {
      userDropdownMenu.style.display = 'none';
    });
    
    // Close on escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        userDropdownMenu.style.display = 'none';
      }
    });
  }

  // Date Filter Functionality
  function initDateFilter() {
    const dateFilter = document.getElementById('dateFilter');
    const calendarTrigger = document.getElementById('calendarTrigger');

    if (!dateFilter || !calendarTrigger) return;

    calendarTrigger.addEventListener('click', () => {
      if (dateFilter.showPicker) {
        dateFilter.showPicker();
      } else {
        dateFilter.focus();
      }
    });
    
    dateFilter.addEventListener('change', function() {
      applyDateFilter(this.value);
    });
  }

  // Create Placeholder Charts
  function createPlaceholderCharts() {
    // Stock Movement Chart Placeholder
    const trendCtx = document.getElementById('trendChart');
    if (trendCtx) {
      trendChart = new Chart(trendCtx, {
        type: 'line',
        data: {
          labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
          datasets: [{
            label: 'Stock Movement',
            data: [0, 0, 0, 0, 0, 0, 0],
            borderColor: '#3b3183',
            backgroundColor: 'rgba(59, 49, 131, 0.05)',
            tension: 0.4,
            fill: true,
            pointRadius: 4,
            pointBackgroundColor: '#3b3183'
          }]
        },
        options: getChartOptions('Stock Movement')
      });
    }

    // Inventory Chart Placeholder
    const inventoryCtx = document.getElementById('inventoryChart');
    if (inventoryCtx) {
      inventoryChart = new Chart(inventoryCtx, {
        type: 'doughnut',
        data: {
          labels: ['Healthy', 'Low', 'Critical'],
          datasets: [{
            data: [0, 0, 0],
            backgroundColor: ['#23b07a', '#f08a24', '#e05252'],
            borderWidth: 2,
            borderColor: '#fff'
          }]
        },
        options: getChartOptions('Inventory Status', true)
      });
    }

    // Category Chart Placeholder
    const categoryCtx = document.getElementById('categoryChart');
    if (categoryCtx) {
      categoryChart = new Chart(categoryCtx, {
        type: 'bar',
        data: {
          labels: ['No Data'],
          datasets: [{
            label: 'Sales',
            data: [0],
            backgroundColor: '#3b3183',
            borderRadius: 4
          }]
        },
        options: getChartOptions('Category Performance')
      });
    }
  }

  // Load Dashboard Data
  async function loadDashboardData() {
    showLoading();
    
    try {
      const response = await fetch(dashboardConfig.apiUrl, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
      });
      
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      
      const data = await response.json();
      updateDashboard(data);
      hideLoading();
      
    } catch (error) {
      console.error('Error loading dashboard data:', error);
      hideLoading();
      showError('Failed to load dashboard data. Please try again.');
    }
  }

  // Apply Date Filter
  async function applyDateFilter(date) {
    showLoading();
    
    try {
      const response = await fetch(`${dashboardConfig.apiUrl}?date=${date}`, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
      });
      
      if (!response.ok) throw new Error('Network error');
      
      const data = await response.json();
      updateDashboard(data);
      hideLoading();
      showToast(`Dashboard updated for ${formatDate(date)}`);
      
    } catch (error) {
      console.error('Error applying date filter:', error);
      hideLoading();
      showError('Failed to update dashboard');
    }
  }

  // Update Dashboard with Data
  function updateDashboard(data) {
    // Update Stats
    updateStats(data.stats);
    
    // Update Charts
    updateCharts(data.charts);
    
    // Update Top Products
    updateTopProducts(data.topProducts || []);
    
    // Update Period Labels
    updatePeriodLabels(data.date);
  }

  // Update Statistics
  function updateStats(stats) {
    if (!stats) return;
    
    const statElements = {
      'totalProducts': 'totalProducts',
      'stockOutToday': 'stockOutToday',
      'todayRevenue': 'todayRevenue',
      'lowStock': 'lowStock',
      'nearExpiry': 'nearExpiry',
      'healthyStock': 'healthyStockCount',
      'warningStock': 'warningStockCount',
      'criticalStock': 'criticalStockCount',
      'outOfStock': 'outOfStockCount'
    };
    
    Object.entries(statElements).forEach(([key, elementId]) => {
      const element = document.getElementById(elementId);
      if (element) {
        element.textContent = formatNumber(stats[key] || 0);
      }
    });
  }

  // Update Charts
  function updateCharts(charts) {
    if (!charts) return;
    
    // Update Stock Movement Chart
    if (trendChart && charts.salesTrend) {
      trendChart.data.labels = charts.salesTrend.labels;
      trendChart.data.datasets[0].data = charts.salesTrend.units;
      trendChart.update();
    }
    
    // Update Inventory Chart
    if (inventoryChart && charts.inventoryStatus) {
      // Only show Healthy, Low, Critical (skip Out of Stock for doughnut chart)
      const inventoryData = [
        charts.inventoryStatus.data[0] || 0, // Healthy
        charts.inventoryStatus.data[1] || 0, // Low
        charts.inventoryStatus.data[2] || 0  // Critical
      ];
      inventoryChart.data.datasets[0].data = inventoryData;
      inventoryChart.update();
    }
    
    // Update Category Chart
    if (categoryChart && charts.categoryPerformance) {
      categoryChart.data.labels = charts.categoryPerformance.labels;
      categoryChart.data.datasets[0].data = charts.categoryPerformance.data;
      categoryChart.update();
    }
  }

  // Update Top Products
  function updateTopProducts(products) {
    const tbody = document.getElementById('topProductsList');
    if (!tbody || !products.length) return;
    
    let html = '';
    products.forEach((product, index) => {
      const stockClass = getStockClass(product.stock);
      
      html += `
        <tr>
          <td>
            <div style="font-weight:600">${product.name}</div>
            <small class="text-muted">SKU: ${product.sku}</small>
          </td>
          <td>${product.category}</td>
          <td class="text-end">
            <span class="unit-sold-badge">${product.sold}</span>
          </td>
          <td class="text-end">
            <span class="status-badge ${stockClass}">${product.stock}</span>
          </td>
        </tr>
      `;
    });
    
    tbody.innerHTML = html;
  }

  // Update Period Labels
  function updatePeriodLabels(date) {
    const formattedDate = formatDate(date);
    
    document.getElementById('trendPeriod').textContent = `Week of ${formattedDate}`;
    document.getElementById('topProductsPeriod').textContent = `Week of ${formattedDate}`;
    document.getElementById('categoryPeriod').textContent = `Month of ${new Date(date).toLocaleString('default', { month: 'long' })}`;
  }

  // Utility Functions
  function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
      month: 'short', 
      day: 'numeric', 
      year: 'numeric' 
    });
  }

  function formatNumber(num, decimals = 0) {
    if (typeof num !== 'number') num = parseFloat(num) || 0;
    return num.toLocaleString('en-US', {
      minimumFractionDigits: decimals,
      maximumFractionDigits: decimals
    });
  }

  function getStockClass(stock) {
    if (stock <= 10) return 'badge-danger';
    if (stock <= 20) return 'badge-warning';
    return 'badge-success';
  }

  function getChartOptions(title, isDoughnut = false) {
    const baseOptions = {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: !isDoughnut,
          position: 'top'
        },
        tooltip: {
          backgroundColor: 'rgba(0, 0, 0, 0.8)',
          titleColor: '#fff',
          bodyColor: '#fff'
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(0,0,0,0.05)'
          },
          ticks: {
            callback: function(value) {
              return formatNumber(value);
            }
          }
        },
        x: {
          grid: {
            display: false
          }
        }
      }
    };

    if (isDoughnut) {
      baseOptions.plugins.legend = {
        position: 'bottom',
        labels: {
          padding: 15,
          usePointStyle: true,
          font: {
            size: 11
          }
        }
      };
      baseOptions.cutout = '70%';
    }

    return baseOptions;
  }

  // UI Feedback Functions
  function showLoading() {
    document.querySelectorAll('.stat-card, .card-small').forEach(card => {
      card.classList.add('loading');
    });
  }

  function hideLoading() {
    document.querySelectorAll('.stat-card, .card-small').forEach(card => {
      card.classList.remove('loading');
    });
  }

  function showToast(message) {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = 'position-fixed bottom-0 end-0 p-3';
    toast.style.zIndex = '9999';
    
    toast.innerHTML = `
      <div class="toast show" role="alert" style="min-width: 250px;">
        <div class="toast-header" style="background-color: #3b3183; color: white;">
          <strong class="me-auto">Dashboard Updated</strong>
          <button type="button" class="btn-close btn-close-white" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
        <div class="toast-body">
          <i class="fas fa-check-circle me-2" style="color: #3b3183;"></i>${message}
        </div>
      </div>
    `;
    
    document.body.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
      if (toast.parentElement) {
        toast.remove();
      }
    }, 3000);
  }

  function showError(message) {
    // Create error toast
    const toast = document.createElement('div');
    toast.className = 'position-fixed bottom-0 end-0 p-3';
    toast.style.zIndex = '9999';
    
    toast.innerHTML = `
      <div class="toast show" role="alert" style="min-width: 250px;">
        <div class="toast-header" style="background-color: #e05252; color: white;">
          <strong class="me-auto">Error</strong>
          <button type="button" class="btn-close btn-close-white" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
        <div class="toast-body">
          <i class="fas fa-times-circle me-2" style="color: #e05252;"></i>${message}
        </div>
      </div>
    `;
    
    document.body.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
      if (toast.parentElement) {
        toast.remove();
      }
    }, 5000);
  }

  // Debug function
  async function debugDashboard() {
    try {
      const response = await fetch(dashboardConfig.debugUrl, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
      });
      
      if (!response.ok) throw new Error('Debug failed');
      
      const data = await response.json();
      console.log('Dashboard Debug:', data);
      alert('Check console for debug information');
      
    } catch (error) {
      console.error('Debug error:', error);
      alert('Debug failed: ' + error.message);
    }
  }
</script>
</body>
</html>