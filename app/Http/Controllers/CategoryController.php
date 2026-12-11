<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Auth::user()
            ->categories()
            ->latest()
            ->paginate(10);

        return view('category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateCategory($request);

        Category::create([
            'name' => $data['name'],
            'type' => $data['type'],
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category successfully created.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        abort_unless((int) $category->user_id === (int) Auth::id(), 404);

        return view('category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        abort_unless((int) $category->user_id === (int) Auth::id(), 404);

        $data = $this->validateCategory($request, $category->id);

        $category->update([
            'name' => $data['name'],
            'type' => $data['type'],
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category successfully updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        abort_unless((int) $category->user_id === (int) Auth::id(), 404);

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category successfully deleted.');
    }

    /**
     * Validate category creation and update requests.
     */
    private function validateCategory(Request $request, ?int $ignoreId = null): array
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
        ]);

        $uniqueRule = Rule::unique('categories', 'name')
            ->where('user_id', Auth::id())
            ->where('type', $request->input('type'));

        if ($ignoreId !== null) {
            $uniqueRule->ignore($ignoreId);
        }

        return $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:60', $uniqueRule],
            'type' => ['required', 'string', 'in:income,expense'],
        ]);
    }
}
