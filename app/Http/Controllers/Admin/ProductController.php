<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        // Search functionality - search across all pages
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ProductName', 'like', "%{$search}%")
                  ->orWhere('ProductDescription', 'like', "%{$search}%")
                  ->orWhere('ProductID', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && is_array($request->status) && count($request->status) > 0) {
            $query->whereIn('ProductStatus', $request->status);
        }

        // Filter by category
        if ($request->has('category') && is_array($request->category) && count($request->category) > 0) {
            $query->whereIn('CategoryID', $request->category);
        }

        // Sorting
        $sort = $request->get('sort', 'ProductID');
        $direction = $request->get('direction', 'asc');
        
        // Only allow specific columns to be sorted
        $allowedSortColumns = ['ProductID', 'ProductName', 'ProductStatus', 'CategoryID'];
        if (!in_array($sort, $allowedSortColumns)) {
            $sort = 'ProductID';
        }
        
        // Validate direction
        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'asc';
        }

        $products = $query->orderBy($sort, $direction)
            ->paginate(3)
            ->appends($request->query()); // Keep search/filter params in pagination links

        // Handle category sorting and pagination
        $catSort = $sort === 'CategoryID' ? 'CategoryID' : 'CategoryID';
        $catDirection = ($sort === 'CategoryID') ? $direction : 'asc';
        
        // Search functionality for categories
        $categoryQuery = Category::withCount('products');
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $categoryQuery->where(function($q) use ($search) {
                $q->where('CategoryName', 'like', "%{$search}%")
                  ->orWhere('CategoryID', 'like', "%{$search}%");
            });
        }
        
        $categories = $categoryQuery->orderBy($catSort, $catDirection)
            ->paginate(3, ['*'], 'cat_page')
            ->appends($request->query()); // Keep all params in pagination links
        
        // Get all categories for the filter dropdown (without pagination)
        $allCategories = Category::all();
        
        $suppliers = Supplier::all();
        
        // Determine which tab to show (default to products)
        $activeTab = $request->get('tab', 'products');

        return view('admin.products', compact(
            'products',
            'categories',
            'allCategories',
            'suppliers',
            'activeTab'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ProductName'        => 'required|string|max:255',
            'ProductDescription' => 'nullable|string',
            'CategoryID'         => 'required|exists:categories,CategoryID',
            'SupplierID'         => 'required|exists:suppliers,SupplierID',
            'ProductStatus'      => 'required|in:Available,Phase Out',
        ]);

        DB::beginTransaction();
        try {
            // Generate ProductID: e.g., "PROD0001" (WITHOUT DASH)
            $lastProduct = Product::orderByDesc('ProductID')->first();
            
            if ($lastProduct) {
                // Extract number from ProductID (handles PROD0001 format)
                if (preg_match('/PROD(\d+)/', $lastProduct->ProductID, $matches)) {
                    $nextNumber = (int)$matches[1] + 1;
                } else {
                    $nextNumber = 1;
                }
            } else {
                $nextNumber = 1;
            }
            
            $productID = 'PROD' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            
            // Generate SKU based on category
            $category = Category::findOrFail($request->CategoryID);
            $prefix = strtoupper(substr($category->CategoryName, 0, 3));
            
            // Find the last SKU for this category prefix
            $lastSKU = Product::where('SKUNumber', 'LIKE', $prefix . '-%')
                ->orderByDesc('SKUNumber')
                ->first();
            
            if ($lastSKU) {
                // Extract number from SKU (e.g., BEA-0001 -> 1)
                if (preg_match('/-(\d+)$/', $lastSKU->SKUNumber, $matches)) {
                    $nextSKUNumber = (int)$matches[1] + 1;
                } else {
                    $nextSKUNumber = 1;
                }
            } else {
                $nextSKUNumber = 1;
            }
            
            $skuNumber = $prefix  . str_pad($nextSKUNumber, 4, '0', STR_PAD_LEFT);

            // Check if SKU already exists (safety check)
            $existingSKU = Product::where('SKUNumber', $skuNumber)->first();
            if ($existingSKU) {
                // If SKU exists, increment until we find a unique one
                $counter = $nextSKUNumber;
                do {
                    $counter++;
                    $skuNumber = $prefix . '-' . str_pad($counter, 4, '0', STR_PAD_LEFT);
                } while (Product::where('SKUNumber', $skuNumber)->exists());
            }

            // Create Product
            $product = Product::create([
                'ProductID'          => $productID,
                'SKUNumber'          => $skuNumber,
                'ProductName'        => $request->ProductName,
                'ProductDescription' => $request->ProductDescription,
                'CategoryID'         => $request->CategoryID,
                'SupplierID'         => $request->SupplierID,
                'ProductStatus'      => $request->ProductStatus,
            ]);

            DB::commit();

            // Calculate the last page of products for auto-navigation
            $totalProducts = Product::count();
            $itemsPerPage = 3; // Should match pagination in index method
            $lastPage = ceil($totalProducts / $itemsPerPage);
            
            // Redirect to the last page of products tab with tab parameter
            return redirect()->route('admin.products', [
                'tab' => 'products',
                'page' => $lastPage
            ])
                ->with('success', "Product created successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Product creation failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to create product: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'ProductName'        => 'required|string|max:255',
            'ProductDescription' => 'nullable|string',
            'CategoryID'         => 'required|exists:categories,CategoryID',
            'SupplierID'         => 'required|exists:suppliers,SupplierID',
            'ProductStatus'      => 'required|in:Available,Phase Out',
        ]);

        try {
            $product->update([
                'ProductName'       => $request->ProductName,
                'ProductDescription'=> $request->ProductDescription,
                'CategoryID'        => $request->CategoryID,
                'SupplierID'        => $request->SupplierID,
                'ProductStatus'     => $request->ProductStatus,
            ]);

            // Calculate which page this product belongs to
            $productCount = Product::where('ProductID', '<=', $id)->count();
            $itemsPerPage = 3; // Should match pagination in index method
            $page = ceil($productCount / $itemsPerPage);

            // Redirect to the product's page with tab parameter
            return redirect()->route('admin.products', [
                'tab' => 'products',
                'page' => $page
            ])
                ->with('success', 'Product updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update product: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $product = Product::findOrFail($id);

            // Check if product has any stock records
            if ($product->stockIns()->exists()) {
                return redirect()->back()
                    ->with('error', 'Cannot delete product. It has stock records. Please remove stock records first in the Stock In module.');
            }

            // Calculate which page the product was on
            $productCountBefore = Product::where('ProductID', '<', $id)->count();
            $itemsPerPage = 3; // Should match pagination in index method
            $pageBefore = ceil($productCountBefore / $itemsPerPage);
            
            // Determine the page to redirect to after deletion
            $totalProducts = Product::count();
            $totalPagesAfter = ceil(($totalProducts - 1) / $itemsPerPage);
            
            // If current page will be empty after deletion, go to previous page (or page 1)
            $redirectPage = max(1, min($pageBefore, $totalPagesAfter));

            $product->delete();

            DB::commit();

            // Redirect to appropriate page with tab parameter
            return redirect()->route('admin.products', [
                'tab' => 'products',
                'page' => $redirectPage
            ])
                ->with('success', 'Product deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error deleting product: ' . $e->getMessage());
        }
    }
}