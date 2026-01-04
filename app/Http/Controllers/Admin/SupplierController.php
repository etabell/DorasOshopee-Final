<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 


class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withCount('products');

        // Search functionality - search across all pages
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('SupplierName', 'like', "%{$search}%")
                  ->orWhere('SupplierContactNo', 'like', "%{$search}%")
                  ->orWhere('Address', 'like', "%{$search}%");
            });
        }

        // Filter by status - check both 'status' and 'status[]'
        $statuses = $request->has('status[]') ? $request->input('status[]', []) : ($request->has('status') ? (array)$request->input('status', []) : []);
        if (!empty($statuses) && count($statuses) > 0) {
            $query->whereIn('Status', $statuses);
        }

        // Filter by products - check both 'products' and 'products[]'
        $products = $request->has('products[]') ? $request->input('products[]', []) : ($request->has('products') ? (array)$request->input('products', []) : []);
        if (!empty($products) && count($products) > 0) {
            $query->where(function($q) use ($products) {
                foreach ($products as $product) {
                    if ($product === 'with') {
                        // With products: products_count >= 1
                        $q->orWhere(DB::raw('(SELECT COUNT(*) FROM products WHERE products.SupplierID = suppliers.SupplierID)'), '>=', 1);
                    } elseif ($product === 'without') {
                        // Without products: products_count = 0
                        $q->orWhere(DB::raw('(SELECT COUNT(*) FROM products WHERE products.SupplierID = suppliers.SupplierID)'), '=', 0);
                    }
                }
            });
        }

        // Sorting
        $sortColumn = $request->input('sort', 'SupplierID');
        $sortDirection = $request->input('direction', 'asc');
        
        // Validate sort column to prevent SQL injection
        $allowedSortColumns = ['SupplierID', 'SupplierName', 'SupplierContactNo', 'Status'];
        if (!in_array($sortColumn, $allowedSortColumns)) {
            $sortColumn = 'SupplierID';
        }
        
        // Validate sort direction
        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        $suppliers = $query->orderBy($sortColumn, $sortDirection)
            ->paginate(3)
            ->appends($request->query()); // Keep search/filter params in pagination links

        return view('admin.supplier', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'SupplierName'      => 'required|string|max:255',
            // Exactly 11 digits, starting with 09 (e.g. 09123456789)
            'SupplierContactNo' => 'required|string|size:11|regex:/^09\d{9}$/',
            'Address'           => 'required|string',
            'Status'            => 'required|in:Active,Inactive,Pending'
        ]);

        // Auto-generate SupplierID: SUP001, SUP002...
        $lastSupplier = Supplier::orderBy('SupplierID', 'desc')->first();
        $newId = $lastSupplier ? intval(substr($lastSupplier->SupplierID, 3)) + 1 : 1;
        $supplierId = 'SUP' . str_pad($newId, 3, '0', STR_PAD_LEFT);

        Supplier::create([
            'SupplierID' => $supplierId,
            'SupplierName' => $request->SupplierName,
            'SupplierContactNo' => $request->SupplierContactNo,
            'Address' => $request->Address,
            'Status' => $request->Status,
        ]);

        // Redirect to last page if requested
        if ($request->has('redirect_page') && $request->redirect_page === 'last') {
            $lastPage = ceil(Supplier::count() / 3); // 3 is the pagination per_page value
            return redirect()->route('admin.supplier', ['page' => $lastPage])
                ->with('success', 'Supplier created successfully!');
        }

        return redirect()->route('admin.supplier')
            ->with('success', 'Supplier created successfully!');
    }

    public function edit($id)
    {
        // Use where clause with SupplierID instead of find()
        $supplier = DB::table('Suppliers')
            ->where('SupplierID', $id)
            ->first();
    
        if (!$supplier) {
            return redirect()->route('admin.supplier')->with('error', 'Supplier not found.');
        }
    
        return response()->json($supplier);
    }
    
    public function update(Request $request, $id)
    {
        // Find supplier by SupplierID
        $supplier = DB::table('Suppliers')
            ->where('SupplierID', $id)
            ->first();
    
        if (!$supplier) {
            return redirect()->route('admin.supplier')->with('error', 'Supplier not found.');
        }
    
        $request->validate([
            'SupplierName'      => 'required|string|max:255',
            'SupplierContactNo' => 'required|string|size:11|regex:/^09\d{9}$/',
            'Address'           => 'required|string',
            'Status'            => 'required|in:Active,Inactive'
        ]);
    
        DB::table('Suppliers')
            ->where('SupplierID', $id)
            ->update([
                'SupplierName' => $request->SupplierName,
                'SupplierContactNo' => $request->SupplierContactNo,
                'Address' => $request->Address,
                'Status' => $request->Status,
                'updated_at' => now(),
            ]);
    
        return redirect()->route('admin.supplier')
            ->with('success', 'Supplier updated successfully!');
    }
    
    public function destroy($id)
    {
        $supplier = DB::table('Suppliers')
            ->where('SupplierID', $id)
            ->first();
    
        if (!$supplier) {
            return redirect()->route('admin.supplier')->with('error', 'Supplier not found.');
        }
    
        // Check if supplier has products
        $productCount = DB::table('Products')
            ->where('SupplierID', $id)
            ->count();
    
        if ($productCount > 0) {
            return back()->with('error', 'Cannot delete supplier with linked products!');
        }
    
        DB::table('Suppliers')
            ->where('SupplierID', $id)
            ->delete();
    
        return back()->with('success', 'Supplier deleted successfully!');
    }
    
    public function show($id)
    {
        $supplier = DB::table('Suppliers')
            ->where('SupplierID', $id)
            ->first();
    
        if (!$supplier) {
            return response()->json(['error' => 'Supplier not found.'], 404);
        }
    
        // Get products count
        $productsCount = DB::table('Products')
            ->where('SupplierID', $id)
            ->count();
    
        $supplier->products_count = $productsCount;
    
        return response()->json($supplier);
    }
}