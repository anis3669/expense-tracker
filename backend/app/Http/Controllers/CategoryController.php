<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->categories()->orderBy('name');

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        return response()->json($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $category = $request->user()->categories()->create($this->validated($request));

        return response()->json($category, 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $category = $request->user()->categories()->findOrFail($id);
        $category->update($this->validated($request, $category->id));

        return response()->json($category);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        // transactions keep existing (category_id becomes NULL), budgets are removed
        $request->user()->categories()->findOrFail($id)->delete();

        return response()->json(null, 204);
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => [
                'required', 'string', 'max:60',
                Rule::unique('categories')
                    ->where('user_id', $request->user()->id)
                    ->where('type', $request->input('type'))
                    ->ignore($ignoreId),
            ],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);
    }
}
