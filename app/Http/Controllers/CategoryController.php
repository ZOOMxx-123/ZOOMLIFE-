<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Categories\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CategoryController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request): View
    {
        $categories = $request->user()
            ->categories()
            ->withCount('tasks')
            ->orderBy('is_system', 'desc')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data         = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        $request->user()->categories()->create($data);

        return redirect()
            ->route('categories.index')
            ->with('success', '✅ Catégorie créée !');
    }

    public function edit(Request $request, Category $category): View
    {
        $this->authorize('update', $category);

        return view('categories.edit', compact('category'));
    }

    public function update(StoreCategoryRequest $request, Category $category): RedirectResponse
    {
        $this->authorize('update', $category);

        $data         = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        $category->update($data);

        return redirect()
            ->route('categories.index')
            ->with('success', '✅ Catégorie mise à jour !');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', '🗑️ Catégorie supprimée.');
    }
}