<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the user's expenses.
     */
    public function index(Request $request): JsonResponse
    {
        $expenses = $request->user()
            ->expenses()
            ->latest('expense_date')
            ->latest('id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Expenses retrieved successfully.',
            'data' => $expenses,
        ]);
    }

    /**
     * Store a newly created expense.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'expense_date' => ['required', 'date'],
        ]);

        $expense = $request->user()->expenses()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Expense created successfully.',
            'data' => $expense,
        ], 201);
    }

    /**
     * Display the specified expense.
     */
    public function show(Request $request, Expense $expense): JsonResponse
    {
        $this->authorizeExpense($request, $expense);

        return response()->json([
            'success' => true,
            'message' => 'Expense retrieved successfully.',
            'data' => $expense,
        ]);
    }

    /**
     * Update the specified expense.
     */
    public function update(Request $request, Expense $expense): JsonResponse
    {
        $this->authorizeExpense($request, $expense);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'expense_date' => ['required', 'date'],
        ]);

        $expense->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Expense updated successfully.',
            'data' => $expense->fresh(),
        ]);
    }

    /**
     * Remove the specified expense.
     */
    public function destroy(Request $request, Expense $expense): JsonResponse
    {
        $this->authorizeExpense($request, $expense);

        $expense->delete();

        return response()->json([
            'success' => true,
            'message' => 'Expense deleted successfully.',
        ]);
    }

    /**
     * Ensure the authenticated user owns the expense.
     */
    private function authorizeExpense(Request $request, Expense $expense): void
    {
        abort_unless(
            $expense->user_id === $request->user()->id,
            403,
            'You are not authorized to access this expense.'
        );
    }
}