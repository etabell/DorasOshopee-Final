<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'CategoryName' => 'required|string|max:255|unique:categories,CategoryName'
        ]);

        Category::create($request->only('CategoryName')); // Let model generate ID & prefix

        // Calculate the last page of categories for auto-navigation
        $totalCategories = Category::count();
        $itemsPerPage = 3; // Should match pagination in ProductController
        $lastPage = ceil($totalCategories / $itemsPerPage);
        
        // Redirect to the last page of categories tab with tab parameter
        return redirect()->route('admin.products', [
            'tab' => 'categories',
            'cat_page' => $lastPage
        ])
            ->with('success', 'Category created successfully!');
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'CategoryName' => 'required|string|max:255|unique:categories,CategoryName,' . $category->CategoryID . ',CategoryID',
        ]);

        $data = $request->only(['CategoryName']);

        

        $category->update($data);

        // Calculate which page this category belongs to
        $categoryCount = Category::where('CategoryID', '<=', $id)->count();
        $itemsPerPage = 3; // Should match pagination in ProductController
        $page = ceil($categoryCount / $itemsPerPage);

        // Redirect to the category's page with tab parameter
        return redirect()->route('admin.products', [
            'tab' => 'categories',
            'cat_page' => $page
        ])
            ->with('success', 'Category updated successfully!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->exists()) {
            return back()->with('error', 'Cannot delete category with assigned products.');
        }

        // Calculate which page the category was on
        $categoryCountBefore = Category::where('CategoryID', '<', $id)->count();
        $itemsPerPage = 3; // Should match pagination in ProductController
        $pageBefore = ceil($categoryCountBefore / $itemsPerPage);
        
        // Determine the page to redirect to after deletion
        $totalCategories = Category::count();
        $totalPagesAfter = ceil(($totalCategories - 1) / $itemsPerPage);
        
        // If current page will be empty after deletion, go to previous page (or page 1)
        $redirectPage = max(1, min($pageBefore, $totalPagesAfter));
        
        $category->delete();

        // Redirect to appropriate page with tab parameter
        return redirect()->route('admin.products', [
            'tab' => 'categories',
            'cat_page' => $redirectPage
        ])
            ->with('success', 'Category deleted successfully!');
    }
}