<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['user_id', 'name', 'type', 'color'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    /** Starter categories every new account gets. */
    public static function createDefaults(User $user): void
    {
        $defaults = [
            ['Salary', 'income', '#10b981'],
            ['Freelance', 'income', '#14b8a6'],
            ['Other income', 'income', '#84cc16'],
            ['Food & Dining', 'expense', '#f97316'],
            ['Transport', 'expense', '#3b82f6'],
            ['Rent & Utilities', 'expense', '#8b5cf6'],
            ['Shopping', 'expense', '#ec4899'],
            ['Health', 'expense', '#ef4444'],
            ['Entertainment', 'expense', '#eab308'],
            ['Education', 'expense', '#06b6d4'],
        ];

        foreach ($defaults as [$name, $type, $color]) {
            $user->categories()->create(compact('name', 'type', 'color'));
        }
    }
}
