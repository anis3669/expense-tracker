<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BudgetController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $month = $request->validate(['month' => ['nullable', 'date_format:Y-m']])['month']
            ?? now()->format('Y-m');

        return response()->json(Budget::withSpent($request->user(), $month));
    }

    /** One budget per category per month: saving again updates the amount. */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('user_id', $user->id)->where('type', 'expense'),
            ],
            'month' => ['required', 'date_format:Y-m'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
        ]);

        $budget = $user->budgets()->updateOrCreate(
            ['category_id' => $data['category_id'], 'month' => $data['month']],
            ['amount' => $data['amount']]
        );

        return response()->json($budget, 201);
    }

    public function destroy(Request $request, string $budget): JsonResponse
    {
        $request->user()->budgets()->findOrFail($budget)->delete();

        return response()->json(null, 204);
    }
}
