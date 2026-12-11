<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    protected $fillable = ['user_id', 'category_id', 'month', 'amount'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Budgets of a month (YYYY-MM) together with how much was already spent. */
    public static function withSpent(User $user, string $month): array
    {
        $start = Carbon::createFromFormat('Y-m-d', $month.'-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $spent = $user->transactions()
            ->where('type', 'expense')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        return $user->budgets()
            ->where('month', $month)
            ->with('category:id,name,color')
            ->get()
            ->map(function (Budget $b) use ($spent) {
                $used = (float) ($spent[$b->category_id] ?? 0);
                $limit = (float) $b->amount;

                return [
                    'id' => $b->id,
                    'category_id' => $b->category_id,
                    'category' => $b->category,
                    'month' => $b->month,
                    'amount' => $limit,
                    'spent' => $used,
                    'percent' => $limit > 0 ? round($used / $limit * 100, 1) : 0,
                ];
            })
            ->values()
            ->all();
    }
}
