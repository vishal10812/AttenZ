<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = SubCategory::with('category');

        $selectedCategory = $request->category_id;

        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('sub_category_name', 'like', '%' . $request->search . '%')
                    ->orWhereHas('category', function ($q2) use ($request) {
                        $q2->where('category_name', 'like', '%' . $request->search . '%');
                    });
            });
        }

        $subCategories = $query->latest()->paginate(10);

        return view('sub_categories.index', compact('subCategories', 'selectedCategory'));
    }
    public function create(Request $request)
    {
        $categories = Category::where('status', 1)
            ->orderBy('category_name')
            ->get();

        $selectedCategory = $request->category_id;

        return view('sub_categories.create', compact('categories', 'selectedCategory'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'sub_category_name' => 'required|max:255',
            'description'       => 'required|max:255',
            'status'            => 'required|boolean',
        ]);

        $subCategory = SubCategory::create($request->all());

        return redirect()->route('sub-categories.index', [
            'category_id' => $subCategory->category_id,
        ])->with('success', 'Sub Category created successfully.');
    }

    public function edit(SubCategory $sub_category)
    {
        $categories = Category::where('status', 1)->orderBy('category_name')->get();

        return view('sub_categories.edit', compact('sub_category', 'categories'));
    }

    public function update(Request $request, SubCategory $sub_category)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_name' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'required|boolean'
        ]);

        $sub_category->update($request->all());

        return redirect()->route('sub-categories.index', [
            'category_id' => $sub_category->category_id
        ])->with('success', 'Sub Category updated successfully.');
    }

    public function destroy(SubCategory $sub_category)
    {
        $sub_category->delete();

        return redirect()->route('sub-categories.index')
            ->with('success', 'Sub Category deleted successfully.');
    }
}
