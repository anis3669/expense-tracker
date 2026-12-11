<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $month = $request->validate(['month' => ['nullable', 'date_format:Y-m']])['month']
            ?? now()->format('Y-m');

        $user = $request->user();
        $start = Carbon::createFromFormat('Y-m-d', $month.'-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $range = [$start->toDateString(), $end->toDateString()];

        $income = (float) $user->transactions()->where('type', 'income')->whereBetween('date', $range)->sum('amount');
        $expense = (float) $user->transactions()->where('type', 'expense')->whereBetween('date', $range)->sum('amount');

        $byCategory = $user->transactions()
            ->where('type', 'expense')
            ->whereBetween('date', $range)
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->with('category:id,name,color')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'name' => $row->category?->name ?? 'Uncategorized',
                'color' => $row->category?->color ?? '#9ca3af',
                'total' => (float) $row->total,
            ])
            ->values();

        // last 6 months (including the selected one), grouped in PHP so it works on any database
        $trendStart = $start->copy()->subMonths(5);
        $rows = $user->transactions()
            ->whereBetween('date', [$trendStart->toDateString(), $end->toDateString()])
            ->get(['type', 'amount', 'date'])
            ->groupBy(fn ($t) => $t->date->format('Y-m'));

        $trend = [];
        for ($i = 0; $i < 6; $i++) {
            $m = $trendStart->copy()->addMonths($i);
            $key = $m->format('Y-m');
            $group = $rows->get($key, collect());
            $trend[] = [
                'month' => $key,
                'label' => $m->format('M Y'),
                'income' => (float) $group->where('type', 'income')->sum('amount'),
                'expense' => (float) $group->where('type', 'expense')->sum('amount'),
            ];
        }

        $recent = $user->transactions()
            ->with('category:id,name,color,type')
            ->orderByDesc('date')->orderByDesc('id')
            ->limit(6)->get();

        return response()->json([
            'month' => $month,
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense,
            'savings_rate' => $income > 0 ? round(($income - $expense) / $income * 100, 1) : 0,
            'by_category' => $byCategory,
            'trend' => $trend,
            'budgets' => Budget::withSpent($user, $month),
            'recent' => $recent,
        ]);
    }
}
