<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Inventory Report | Dora's Oshoppe</title>

  <!-- Bootstrap + FontAwesome + Poppins -->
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
    body { font-family: 'Poppins', sans-serif; background: var(--light-bg); padding-top: 0; }

    /* Sidebar - identical to Accounts & Transaction */
    .sidebar {
      min-width: 220px; max-width: 220px; background: #fff;
      border-right: 1px solid #eef2f7; height: 100vh; position: fixed;
      top: 0; left: 0; padding: 22px; display: flex; flex-direction: column;
      overflow: hidden; transition: all 0.3s ease; z-index: 1000;
    }
    .sidebar.mobile-open { transform: translateX(0); }
    .brand { display: flex; align-items: center; gap: 10px; margin-bottom: 18px; }
    .brand img { width: 100px; height: 100px; object-fit: contain; }
    .sidebar .nav-link {
      color: #5b5f72; padding: 12px 8px; border-radius: 10px;
      font-size: 0.95rem; display: flex; align-items: center;
      transition: all 0.2s ease;
    }
    .sidebar .nav-link.active { background: #efeaff; color: var(--primary-color); font-weight: 600; }
    .sidebar .nav-link:hover { background: #f8f9fa; transform: translateX(2px); }
    .sidebar .nav-link i { width: 20px; margin-right: 10px; text-align: center; }
    .sidebar-nav { flex: 1; overflow-y: auto; overflow-x: hidden; margin-top: 18px; }
    .nav.flex-column.ms-3 { border-left: 2px solid #eef2f7; margin-left: 12px !important; padding-left: 8px; }

    /* Mobile */
    .sidebar-toggle { display: none; position: fixed; top: 15px; left: 15px; z-index: 1001;
      background: var(--primary-color); color: white; border: none; border-radius: 8px;
      width: 40px; height: 40px; font-size: 1.2rem; }
    .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 999; }

    /* Content */
    .content-wrap { margin-left: 240px; padding: 28px; transition: all 0.3s ease; }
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

    /* ========== FILTER & SEARCH STYLES ========== */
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

    /* Filter sections */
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

    /* Active filters */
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
    .table-card { border-radius: 12px; border: none; box-shadow: var(--card-shadow); overflow: hidden; }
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
    
    .status-instock { 
      color: var(--success-color); 
    }
    
    .status-low { 
      color: var(--warning-color); 
    }
    
    .status-out { 
      color: var(--danger-color); 
    }

    /* Action buttons */
    .action-buttons {
        display: flex;
        gap: 4px;
        flex-wrap: nowrap;
    }

    .action-buttons .btn {
        padding: 6px 8px;
        font-size: 0.8rem;
    }

    /* Stock Bar */
    .stock-bar { width: 60px; height: 6px; background: #e9ecef; border-radius: 3px; overflow: hidden; display: inline-block; }
    .stock-fill { height: 100%; border-radius: 3px; }
    .stock-high { background: var(--success-color); }
    .stock-medium { background: var(--warning-color); }
    .stock-low { background: var(--danger-color); }

    /* Button Styles */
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

    .btn-outline-danger {
        color: var(--danger-color) !important;
        border-color: var(--danger-color) !important;
    }

    .btn-outline-danger:hover {
        background-color: var(--danger-color) !important;
        border-color: var(--danger-color) !important;
        color: white !important;
    }

    /* Pagination */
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

    /* Modal styles */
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

    /* Empty state */
    .empty-state {
      text-align: center;
      padding: 60px 20px;
    }

    .empty-state i {
      font-size: 4rem;
      color: #dee2e6;
      margin-bottom: 16px;
    }

    .empty-state h5 {
      color: #6c757d;
      margin-bottom: 8px;
    }

    .empty-state p {
      color: #adb5bd;
      margin-bottom: 0;
    }

    /* Responsive */
    @media (max-width: 991.98px) {
      .sidebar { transform: translateX(-100%); width: 280px; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
      .sidebar.mobile-open { transform: translateX(0); }
      .sidebar-toggle, .sidebar-overlay { display: flex !important; }
      .content-wrap { margin-left: 0; padding: 70px 16px 16px; }
      .topbar { flex-direction: column; align-items: stretch; }
      .user-section, .filter-container { align-items: stretch; min-width: 100%; }
      .search-input { min-width: 100%; }
      .filter-menu { right: auto; left: 0; }
      
      .user-dropdown {
        width: 100%;
      }

      .user-dropdown-toggle {
        width: 100%;
        justify-content: center;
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
  </style>
</head>
<body>

@php
    // Get employee data
    $user = Auth::user() ?? null;
    $employeeName = 'Admin'; // Default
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

    // Fetch all products with their current stock calculations
    $allProducts = \App\Models\Product::with(['category', 'pricing'])
        ->get()
        ->map(function($product) {
            // Calculate total stock in quantity for this product
            $totalStockIn = \App\Models\StockIn::where('ProductID', $product->ProductID)
                ->where('ProdStatus', 'Received')
                ->sum('Qty');
            
            // Calculate total sold quantity from completed orders
            $totalSold = \App\Models\OrderDetail::where('ProductID', $product->ProductID)
                ->whereHas('order', function($query) {
                    $query->where('OrderStatus', 'Completed');
                })
                ->sum('OrderQty');
            
            // Calculate total pulled out quantity for this product
            $totalPullOut = \App\Models\PullOut::where('ProductID', $product->ProductID)
                ->sum('PullOutQty');
            
            $product->current_stock = max(0, $totalStockIn - $totalSold - $totalPullOut);
            $product->total_stock_in = $totalStockIn;
            $product->total_pull_out = $totalPullOut;
            $product->total_sold = $totalSold;
            
            return $product;
        });

    // Apply search filter
    if (request('search')) {
        $search = strtolower(request('search'));
        $allProducts = $allProducts->filter(function($product) use ($search) {
            return str_contains(strtolower($product->ProductID ?? ''), $search) ||
                   str_contains(strtolower($product->ProductName ?? ''), $search) ||
                   str_contains(strtolower($product->SKUNumber ?? ''), $search) ||
                   ($product->category && str_contains(strtolower($product->category->CategoryName ?? ''), $search));
        });
    }
    
    // Apply category filter
    if (request('categories')) {
        $categories = request('categories');
        $allProducts = $allProducts->filter(function($product) use ($categories) {
            return in_array($product->CatID, $categories);
        });
    }
    
    // Apply stock status filter
    if (request('stock_status')) {
        $stockStatus = request('stock_status');
        $allProducts = $allProducts->filter(function($product) use ($stockStatus) {
            $currentStock = $product->current_stock ?? 0;
            $reorderLevel = $product->ReorderLvl ?? 5;
            
            if (in_array('out', $stockStatus) && $currentStock <= 0) {
                return true;
            }
            if (in_array('low', $stockStatus) && $currentStock > 0 && $currentStock <= $reorderLevel) {
                return true;
            }
            if (in_array('instock', $stockStatus) && $currentStock > $reorderLevel) {
                return true;
            }
            return false;
        });
    }
    
    // Sort by stock status and product name
    $allProducts = $allProducts->sort(function($a, $b) {
        $stockA = $a->current_stock ?? 0;
        $stockB = $b->current_stock ?? 0;
        $reorderA = $a->ReorderLvl ?? 5;
        $reorderB = $b->ReorderLvl ?? 5;
        
        // Sort by stock status priority
        if ($stockA <= 0 && $stockB > 0) return 1;
        if ($stockA > 0 && $stockB <= 0) return -1;
        if ($stockA <= $reorderA && $stockB > $reorderB) return 1;
        if ($stockA > $reorderA && $stockB <= $reorderB) return -1;
        
        // Then sort by product name
        return strcmp($a->ProductName ?? '', $b->ProductName ?? '');
    });
    
    // Manual pagination
    $currentPage = request('page', 1);
    $perPage = 15;
    $offset = ($currentPage - 1) * $perPage;
    $products = $allProducts->slice($offset, $perPage);
    $totalProducts = $allProducts->count();
    
    $lowStockCount = 0;
    $outOfStockCount = 0;
    
    // Calculate stock counts
    foreach ($allProducts as $product) {
        $currentStock = $product->current_stock ?? 0;
        $reorderLevel = $product->ReorderLvl ?? 5;
        
        if ($currentStock <= 0) {
            $outOfStockCount++;
        } elseif ($currentStock <= $reorderLevel) {
            $lowStockCount++;
        }
    }
    
    // Get categories for filter dropdown
    $categories = \App\Models\Category::orderBy('CategoryName')->get();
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
      <small class="text-muted">Gift Shop</small>
    </div>
  </div>

  <div class="sidebar-nav">
    <nav class="nav flex-column">
      <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i> <span>Dashboard</span></a>
      <a class="nav-link" href="{{ route('admin.accounts') }}"><i class="fas fa-user-circle"></i> <span>Accounts</span></a>

      <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#recordsSubmenu">
        <i class="fas fa-archive"></i> <span>Records</span>
      </a>
      <div class="collapse" id="recordsSubmenu">
        <div class="nav flex-column ms-3">
          <a class="nav-link" href="{{ route('admin.supplier') }}"><i class="fas fa-truck"></i> Suppliers</a>
          <a class="nav-link" href="{{ route('admin.employees') }}"><i class="fas fa-users"></i> Employees</a>
          <a class="nav-link" href="{{ route('admin.products') }}"><i class="fas fa-box"></i> Products</a>
        </div>
      </div>

      <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#transactionsSubmenu">
        <i class="fas fa-exchange-alt"></i> <span>Inventory</span>
      </a>
      <div class="collapse" id="transactionsSubmenu">
        <div class="nav flex-column ms-3">
          <a class="nav-link" href="{{ route('admin.stockin') }}"><i class="fas fa-arrow-circle-down"></i> Stock In</a>
          <a class="nav-link" href="{{ route('admin.pullout') }}"><i class="fas fa-arrow-circle-up"></i> Pullouts</a>
        </div>
      </div>

      <a class="nav-link dropdown-toggle active" href="#" data-bs-toggle="collapse" data-bs-target="#reportsSubmenu">
        <i class="fas fa-chart-bar"></i> <span>Reports</span>
      </a>
      <div class="collapse show" id="reportsSubmenu">
        <div class="nav flex-column ms-3">
          <a class="nav-link" href="{{ route('admin.transaction') }}"><i class="fas fa-file-invoice-dollar"></i> Transaction</a>
          <a class="nav-link active" href="{{ route('admin.inventory') }}"><i class="fas fa-clipboard-list"></i> Inventory</a>
        </div>
      </div>
    </nav>
  </div>
</aside>

<main class="content-wrap" id="contentWrap">
  <div class="topbar">
    <div class="page-title-section">
      <h4 class="mb-1">Inventory Report</h4>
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
        <form method="GET" action="{{ route('admin.inventory') }}" class="search-filter-section" id="filterForm">
          <div class="search-filter-row">
            <div class="input-group search-input">
              <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
              <input type="text" class="form-control" name="search" placeholder="Search..." id="searchInput" value="{{ request('search') }}">
            </div>

            <div class="filter-dropdown">
              <button type="button" class="filter-toggle" id="filterToggle">
                <i class="fas fa-filter"></i> <span>Filter</span>
                <i class="fas fa-chevron-down ms-1" style="font-size: 0.8rem;"></i>
              </button>
              
              <div class="filter-menu" id="filterMenu">
                <div class="filter-section">
                  <div class="filter-section-title">Stock Status</div>
                  <div class="filter-options">
                    <div class="filter-option">
                      <input type="checkbox" name="stock_status[]" id="status-instock" value="instock" {{ in_array('instock', request('stock_status', [])) || !request('stock_status') ? 'checked' : '' }}>
                      <label for="status-instock">In Stock</label>
                    </div>
                    <div class="filter-option">
                      <input type="checkbox" name="stock_status[]" id="status-low" value="low" {{ in_array('low', request('stock_status', [])) || !request('stock_status') ? 'checked' : '' }}>
                      <label for="status-low">Low Stock</label>
                    </div>
                    <div class="filter-option">
                      <input type="checkbox" name="stock_status[]" id="status-out" value="out" {{ in_array('out', request('stock_status', [])) || !request('stock_status') ? 'checked' : '' }}>
                      <label for="status-out">Out of Stock</label>
                    </div>
                  </div>
                </div>
                
                <div class="filter-section">
                  <div class="filter-section-title">Category</div>
                  <div class="filter-options">
                    @foreach($categories ?? [] as $category)
                    <div class="filter-option">
                      <input type="checkbox" name="categories[]" id="category-{{ $category->CatID ?? $category->id }}" value="{{ $category->CatID ?? $category->id }}" {{ in_array($category->CatID ?? $category->id, request('categories', [])) || !request('categories') ? 'checked' : '' }}>
                      <label for="category-{{ $category->CatID ?? $category->id }}">{{ $category->CategoryName ?? $category->CatName }}</label>
                    </div>
                    @endforeach
                  </div>
                </div>
                
                <div class="filter-actions">
                  <button type="submit" class="btn-apply" id="applyFilters">Apply Filters</button>
                  <button type="button" class="btn-clear" id="clearFilters">Reset Filters</button>
                </div>
              </div>
            </div>
          </div>
        </form>
        
        <div class="active-filters {{ request()->except('page') ? 'has-filters' : '' }}" id="activeFilters">
          @if(request()->except('page'))
            <span class="text-muted">Active filters:</span>
            @foreach(request()->except('page') as $key => $value)
              @if(!empty($value))
                <div class="filter-tag">
                  {{ $key }}: {{ is_array($value) ? implode(', ', $value) : $value }}
                  <button type="button" class="filter-tag-remove" data-filter="{{ $key }}">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              @endif
            @endforeach
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- Alerts --}}
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
      <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
      <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  {{-- Products Inventory --}}
  <div class="card table-card">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h5 class="card-title mb-0">Current Inventory</h5>
        <div class="d-flex gap-2">
          <button class="btn btn-primary" id="exportPdfBtn">
            <i class="fas fa-file-pdf me-2"></i> Export PDF
          </button>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle" id="inventoryTable">
          <thead class="table-light">
            <tr>
              @php
                  $currentSort = request('sort', 'ProductName');
                  $currentDirection = request('direction', 'asc');
                  
                  function getSortUrl($column, $currentSort, $currentDirection) {
                      $params = request()->except(['sort', 'direction', 'page']);
                      $params['sort'] = $column;
                      
                      // Toggle direction if clicking the same column
                      if ($currentSort === $column && $currentDirection === 'asc') {
                          $params['direction'] = 'desc';
                      } else {
                          $params['direction'] = 'asc';
                      }
                      
                      return route('admin.inventory', $params);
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
              <th class="sortable {{ $currentSort === 'ProductID' ? 'active' : '' }}" 
                  onclick="window.location.href='{{ getSortUrl('ProductID', $currentSort, $currentDirection) }}'">
                PRODUCT ID
                <span class="sort-icon">{!! getSortIcon('ProductID', $currentSort, $currentDirection) !!}</span>
              </th>
              <th class="sortable {{ $currentSort === 'ProductName' ? 'active' : '' }}" 
                  onclick="window.location.href='{{ getSortUrl('ProductName', $currentSort, $currentDirection) }}'">
                PRODUCT NAME
                <span class="sort-icon">{!! getSortIcon('ProductName', $currentSort, $currentDirection) !!}</span>
              </th>
              <th>CATEGORY</th>
              <th class="sortable {{ $currentSort === 'current_stock' ? 'active' : '' }}" 
                  onclick="window.location.href='{{ getSortUrl('current_stock', $currentSort, $currentDirection) }}'">
                CURRENT STOCK
                <span class="sort-icon">{!! getSortIcon('current_stock', $currentSort, $currentDirection) !!}</span>
              </th>
              <th>REORDER LEVEL</th>
              <th class="sortable {{ $currentSort === 'stock_status' ? 'active' : '' }}" 
                  onclick="window.location.href='{{ getSortUrl('stock_status', $currentSort, $currentDirection) }}'">
                STATUS
                <span class="sort-icon">{!! getSortIcon('stock_status', $currentSort, $currentDirection) !!}</span>
              </th>
              <th class="sortable {{ $currentSort === 'price' ? 'active' : '' }}" 
                  onclick="window.location.href='{{ getSortUrl('price', $currentSort, $currentDirection) }}'">
                PRICE
                <span class="sort-icon">{!! getSortIcon('price', $currentSort, $currentDirection) !!}</span>
              </th>
              <th>ACTIONS</th>
            </tr>
          </thead>
          <tbody id="inventoryTableBody">
            @forelse($products as $product)
              @php
                $currentStock = $product->current_stock ?? 0;
                $reorderLevel = $product->ReorderLvl ?? 5;
                
                // Calculate stock bar percentage
                $maxStock = max($reorderLevel * 3, $currentStock, 1);
                $percent = $currentStock > 0 ? min(100, ($currentStock / $maxStock) * 100) : 0;
                
                // Determine stock bar color
                $fill = 'stock-high';
                if ($currentStock <= 0) {
                    $fill = 'stock-low';
                } elseif ($currentStock <= $reorderLevel) {
                    $fill = 'stock-low';
                } elseif ($currentStock <= $reorderLevel * 2) {
                    $fill = 'stock-medium';
                }
              @endphp
              
              <tr data-stock="{{ $currentStock }}" 
                  data-category="{{ $product->CatID }}">
                <td><strong>{{ $product->ProductID ?? 'N/A' }}</strong></td>
                <td>
                  <div class="fw-semibold">{{ $product->ProductName ?? 'Unnamed Product' }}</div>
                  <small class="text-muted">SKU: {{ $product->SKUNumber ?? 'N/A' }}</small>
                </td>
                <td>{{ $product->category?->CategoryName ?? $product->category?->CatName ?? 'Uncategorized' }}</td>
                <td>
                  <div style="display:flex; align-items:center; gap:8px;">
                    <strong>{{ $product->current_stock ?? 0 }}</strong>
                    <span class="text-muted" style="font-size: 0.75rem;">units</span>
                    <div class="stock-bar">
                      <div class="stock-fill {{ $fill }}" style="width:{{ $percent }}%"></div>
                    </div>
                  </div>
                </td>
                <td>{{ $product->ReorderLvl ?? 10 }}</td>
                <td>
                  @if($currentStock <= 0)
                    <span class="status-badge status-out">Out of Stock</span>
                  @elseif($currentStock <= $reorderLevel)
                    <span class="status-badge status-low">Low Stock</span>
                  @else
                    <span class="status-badge status-instock">In Stock</span>
                  @endif
                </td>
                <td>
                  @if($product->pricing)
                    <div>₱{{ number_format($product->pricing->RetailPrice ?? 0, 2) }}</div>
                    <small class="text-muted">Cost: ₱{{ number_format($product->pricing->OriginalPrice ?? 0, 2) }}</small>
                  @elseif($product->price)
                    <div>₱{{ number_format($product->price ?? 0, 2) }}</div>
                    <small class="text-muted">Cost: ₱{{ number_format($product->cost_price ?? 0, 2) }}</small>
                  @else
                    <div>₱0.00</div>
                    <small class="text-muted">Cost: ₱0.00</small>
                  @endif
                </td>
                <td>
                  <div class="action-buttons">
                    <button class="btn btn-sm btn-outline-primary view-transaction-history" 
                            data-bs-toggle="modal" 
                            data-bs-target="#transactionHistoryModal"
                            data-product-id="{{ $product->ProductID }}"
                            title="View Transaction History">
                      <i class="fas fa-history"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center py-5">
                  <div class="empty-state">
                    <i class="fas fa-box fa-2x mb-3"></i>
                    <h5>No products found</h5>
                    <p class="mb-0">Add products to see them here</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted">
          Total: {{ $totalProducts }} product(s) | 
          Showing: {{ ($currentPage - 1) * $perPage + 1 }}-{{ min($currentPage * $perPage, $totalProducts) }} |
          @if($lowStockCount > 0)
            <span class="text-warning">{{ $lowStockCount }} low stock</span> |
          @endif
          @if($outOfStockCount > 0)
            <span class="text-danger">{{ $outOfStockCount }} out of stock</span>
          @endif
        </div>
        
        {{-- Manual Pagination --}}
        @if($totalProducts > $perPage)
          @php
            $totalPages = ceil($totalProducts / $perPage);
            $queryParams = request()->except('page');
          @endphp
          <nav>
            <ul class="pagination mb-0">
              <li class="page-item {{ $currentPage == 1 ? 'disabled' : '' }}">
                <a class="page-link" href="?page={{ $currentPage - 1 }}&{{ http_build_query($queryParams) }}">
                  &laquo;
                </a>
              </li>
              
              @for($i = 1; $i <= $totalPages; $i++)
                <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                  <a class="page-link" href="?page={{ $i }}&{{ http_build_query($queryParams) }}">
                    {{ $i }}
                  </a>
                </li>
              @endfor
              
              <li class="page-item {{ $currentPage == $totalPages ? 'disabled' : '' }}">
                <a class="page-link" href="?page={{ $currentPage + 1 }}&{{ http_build_query($queryParams) }}">
                  &raquo;
                </a>
              </li>
            </ul>
          </nav>
        @endif
      </div>
    </div>
  </div>
</main>

<!-- Transaction History Modal -->
<div class="modal fade transaction-history-modal" id="transactionHistoryModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-history me-2"></i>Product Transaction History</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="transactionHistoryContent">
        <!-- Content will be loaded dynamically -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Export Date Range Modal -->
<div class="modal fade" id="exportDateRangeModal" tabindex="-1" aria-labelledby="exportDateRangeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exportDateRangeModalLabel">Select Date Range for Export</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="exportDateForm">
          <div class="mb-3">
            <label for="exportFromDate" class="form-label">From Date</label>
            <input type="date" class="form-control" id="exportFromDate" name="start_date" value="{{ request('start_date') }}">
          </div>
          <div class="mb-3">
            <label for="exportToDate" class="form-label">To Date</label>
            <input type="date" class="form-control" id="exportToDate" name="end_date" value="{{ request('end_date') }}">
          </div>
          <div class="text-muted small">
            Leave blank to export the current filtered view (all time).
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="confirmExport">Export PDF</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Sidebar functionality
  const sidebar = document.getElementById('sidebar');
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebarOverlay = document.getElementById('sidebarOverlay');
  
  sidebarToggle.addEventListener('click', () => {
    sidebar.classList.toggle('mobile-open');
    sidebarOverlay.classList.toggle('active');
  });
  
  sidebarOverlay.addEventListener('click', () => {
    sidebar.classList.remove('mobile-open');
    sidebarOverlay.classList.remove('active');
  });
  
  // User dropdown
  document.getElementById('userDropdownToggle')?.addEventListener('click', function(e) {
    e.stopPropagation();
    const menu = document.getElementById('userDropdownMenu');
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
  });
  
  document.addEventListener('click', function() {
    const menu = document.getElementById('userDropdownMenu');
    if (menu) menu.style.display = 'none';
  });
  
  // Filter functionality
  const filterToggle = document.getElementById('filterToggle');
  const filterMenu = document.getElementById('filterMenu');
  
  filterToggle?.addEventListener('click', function(e) {
    e.stopPropagation();
    const visible = filterMenu.style.display === 'block';
    filterMenu.style.display = visible ? 'none' : 'block';
    filterToggle.classList.toggle('active', !visible);
  });
  
  document.addEventListener('click', function() {
    if (filterMenu) {
      filterMenu.style.display = 'none';
    }
    if (filterToggle) {
      filterToggle.classList.remove('active');
    }
  });
  
  filterMenu?.addEventListener('click', function(e) {
    e.stopPropagation();
  });
  
  // Clear filters button
  document.getElementById('clearFilters')?.addEventListener('click', function() {
    const filterForm = document.getElementById('filterForm');
    if (filterForm) {
      filterForm.reset();
      const url = new URL(window.location.href);
      url.search = '';
      window.location.href = url.toString();
    }
  });
  
  // Remove individual filter tags
  document.querySelectorAll('.filter-tag-remove').forEach(button => {
    button.addEventListener('click', function() {
      const filterName = this.dataset.filter;
      const url = new URL(window.location.href);
      url.searchParams.delete(filterName);
      window.location.href = url.toString();
    });
  });
  
  // View transaction history for product
  document.querySelectorAll('.view-transaction-history').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.dataset.productId;
        const modalContent = document.getElementById('transactionHistoryContent');
        
        modalContent.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading transaction history...</p>
            </div>
        `;
        
        fetch(`/admin/inventory/${productId}/transactions`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.text();
        })
        .then(html => {
            modalContent.innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            modalContent.innerHTML = 
                `<div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error loading transaction history: ${error.message}
                </div>`;
        });
    });
  });
  
  // Export PDF - Open date range modal
  document.getElementById('exportPdfBtn')?.addEventListener('click', function() {
    const exportModal = document.getElementById('exportDateRangeModal');
    if (exportModal) {
      const modal = new bootstrap.Modal(exportModal);
      modal.show();
    }
  });

  // Confirm export with selected dates
  document.getElementById('confirmExport')?.addEventListener('click', function() {
    const startDate = document.getElementById('exportFromDate')?.value;
    const endDate = document.getElementById('exportToDate')?.value;

    // Get current filters
    const currentUrl = new URL(window.location.href);
    const params = new URLSearchParams(currentUrl.search);

    // Add or update date range if selected
    if (startDate) {
      params.set('start_date', startDate);
    }
    if (endDate) {
      params.set('end_date', endDate);
    }

    // Build export URL with all current filters + dates
    const exportUrl = '{{ route('admin.reports.inventory.export') }}?' + params.toString();

    // Open in new tab
    window.open(exportUrl, '_blank');

    // Close modal
    const exportModal = document.getElementById('exportDateRangeModal');
    if (exportModal) {
      const modal = bootstrap.Modal.getInstance(exportModal);
      if (modal) modal.hide();
    }
  });
  
  // Auto-hide alerts after 5 seconds
  setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      bsAlert.close();
    });
  }, 5000);
});
</script>
</body>
</html>