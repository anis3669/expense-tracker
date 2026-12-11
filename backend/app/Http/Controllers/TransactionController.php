<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = $this->filtered($request)->with('category:id,name,color,type');

        return response()->json(
            $query->paginate(min((int) $request->query('per_page', 10), 100))
        );
    }

    public function store(Request $request): JsonResponse
    {
        $transaction = $request->user()->transactions()->create($this->validated($request));

        return response()->json($transaction->load('category:id,name,color,type'), 201);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return response()->json(
            $request->user()->transactions()->with('category:id,name,color,type')->findOrFail($id)
        );
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $transaction = $request->user()->transactions()->findOrFail($id);
        $transaction->update($this->validated($request));

        return response()->json($transaction->load('category:id,name,color,type'));
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $request->user()->transactions()->findOrFail($id)->delete();

        return response()->json(null, 204);
    }

    public function export(Request $request): StreamedResponse
    {
        $query = $this->filtered($request)->with('category:id,name');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Type', 'Category', 'Description', 'Amount'], ',', '"', '\\');

            foreach ($query->cursor() as $t) {
                fputcsv($out, [
                    $t->date->format('Y-m-d'),
                    $t->type,
                    $t->category?->name ?? 'Uncategorized',
                    $t->description,
                    $t->amount,
                ], ',', '"', '\\');
            }

            fclose($out);
        }, 'transactions.csv', ['Content-Type' => 'text/csv']);
    }

    /** Shared by the list and the CSV export so both honour the same filters. */
    private function filtered(Request $request): HasMany|Builder
    {
        $query = $request->user()->transactions();

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }
        if ($category = $request->query('category_id')) {
            $query->where('category_id', $category);
        }
        if ($from = $request->query('from')) {
            $query->whereDate('date', '>=', $from);
        }
        if ($to = $request->query('to')) {
            $query->whereDate('date', '<=', $to);
        }
        if ($search = $request->query('search')) {
            $query->where('description', 'like', '%'.addcslashes($search, '%_\\').'%');
        }

        return $query->orderByDesc('date')->orderByDesc('id');
    }

    private function validated(Request $request): array
    {
        $userId = $request->user()->id;

        return $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('user_id', $userId),
            ],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'description' => ['nullable', 'string', 'max:255'],
            'date' => ['required', 'date_format:Y-m-d'],
        ]);
    }
}
