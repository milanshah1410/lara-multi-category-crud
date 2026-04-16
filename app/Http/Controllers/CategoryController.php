<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(): View
    {
        $roots = Category::with('allChildren')->roots()->active()->orderBy('name')->get();

        return view('categories.index', compact('roots'));
    }

    public function create(Request $request): View
    {
        $dropdown  = Category::flatDropdown();
        $parentId  = $request->query('parent_id');

        return view('categories.create', compact('dropdown', 'parentId'));
    }


    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'slug'        => ['nullable', 'string', 'max:120', 'unique:categories,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'parent_id'   => ['nullable', 'integer', 'exists:categories,id'],
            'is_active'   => ['boolean'],
        ]);

        if (!empty($data['parent_id']) && $data['parent_id'] == $request->id) {
            return back()->withErrors(['parent_id' => 'A category cannot be its own parent.']);
        }

        $category = Category::create($data);

        return redirect()->route('categories.index')->with('success', "Category " . $category->name . " created successfully.");
    }

    public function edit(Category $category): View
    {
        $dropdown = Category::flatDropdown(excludeId: $category->id);
        return view('categories.edit', compact('category', 'dropdown'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'slug'        => ['nullable', 'string', 'max:120', Rule::unique('categories', 'slug')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'parent_id'   => ['nullable', 'integer', 'exists:categories,id'],
            'is_active'   => ['boolean'],
        ]);

        if (!empty($data['parent_id'])) {
            $this->guardCircularNesting($category, (int) $data['parent_id']);
        }

        $category->update($data);

        return redirect()->route('categories.index')->with('success', "Category .$category->name. updated.");
    }


    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->count() > 0) {
            return back()->with('error', 'Cannot delete a category that has children. Remove or reassign children first.');
        }

        $name = $category->name;
        $category->delete();

        return redirect()->route('categories.index')->with('success', "Category .$name. deleted.");
    }


    private function guardCircularNesting(Category $category, int $newParentId): void
    {
        if ($newParentId === $category->id) {
            abort(422, 'A category cannot be its own parent.');
        }

        $ancestor = Category::find($newParentId);
        while ($ancestor && $ancestor->parent_id) {
            if ($ancestor->parent_id === $category->id) {
                abort(422, 'Circular nesting detected.');
            }
            $ancestor = $ancestor->parent;
        }
    }
}
