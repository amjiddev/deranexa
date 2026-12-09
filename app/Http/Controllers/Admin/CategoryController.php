<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\CategoriesDataTable;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(CategoriesDataTable $dt = null): View|JsonResponse
    {
        // If no DataTable passed, show basic view
        if ($dt === null) {
            $categories = Category::ordered()->paginate(15);
            return view('admin.categories.index', compact('categories'));
        }
        return $dt->render('admin.categories.index');
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:categories'],
            'description' => ['nullable', 'string'],
            'type'        => ['required', 'in:portfolio,blog'],
            'order'       => ['integer', 'min:0'],
        ]);

        Category::create($v);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function show(Category $category): View
    {
        if ($category->type === 'portfolio') {
            $items = $category->getActivePortfolios();
        } else {
            $items = $category->getActiveBlogs();
        }

        return view('admin.categories.show', compact('category', 'items'));
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $v = $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string'],
            'type'        => ['required', 'in:portfolio,blog'],
            'order'       => ['integer', 'min:0'],
        ]);

        $category->update($v);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();
        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted.');
    }

    /**
     * Get categories by type (API endpoint)
     */
    public function getByType(Request $request): JsonResponse
    {
        $type = $request->input('type', 'portfolio');
        
        $categories = Category::where('type', $type)
            ->ordered()
            ->get(['id', 'name', 'slug']);

        return response()->json($categories);
    }

    /**
     * Reorder categories
     */
    public function reorder(Request $request): JsonResponse
    {
        $v = $request->validate([
            'order' => ['required', 'array'],
        ]);

        foreach ($v['order'] as $index => $id) {
            Category::where('id', $id)->update(['order' => $index]);
        }

        return response()->json(['message' => 'Categories reordered successfully']);
    }
}
