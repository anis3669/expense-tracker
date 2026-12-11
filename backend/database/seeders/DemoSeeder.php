<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/** Creates demo@example.com / password with 6 months of realistic data for the live demo. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'demo@example.com'],
            ['name' => 'Demo User', 'password' => 'password']
        );

        $user->transactions()->delete();
        $user->budgets()->delete();
        $user->categories()->delete();
        Category::createDefaults($user);

        $cat = fn (string $name, string $type) => $user->categories()->where('name', $name)->where('type', $type)->value('id');

        mt_srand(42); // same data every run

        for ($m = 5; $m >= 0; $m--) {
            $month = Carbon::now()->startOfMonth()->subMonths($m);
            $last = $m === 0 ? min(Carbon::now()->day, $month->daysInMonth) : $month->daysInMonth;

            $add = function (string $type, string $category, float $amount, string $desc, int $day) use ($user, $cat, $month, $last) {
                $user->transactions()->create([
                    'type' => $type,
                    'category_id' => $cat($category, $type),
                    'amount' => $amount,
                    'description' => $desc,
                    'date' => $month->copy()->day(min($day, $last))->toDateString(),
                ]);
            };

            $add('income', 'Salary', 3200, 'Monthly salary', 1);
            if (mt_rand(0, 100) > 40) {
                $add('income', 'Freelance', mt_rand(200, 700), 'Freelance project', mt_rand(5, 25));
            }
            $add('expense', 'Rent & Utilities', 950, 'Rent', 2);
            $add('expense', 'Rent & Utilities', mt_rand(60, 110), 'Electricity & internet', 8);

            foreach (['Groceries', 'Lunch out', 'Coffee', 'Dinner', 'Takeaway', 'Groceries'] as $i => $desc) {
                $add('expense', 'Food & Dining', mt_rand(8, 90), $desc, 3 + $i * 4);
            }
            foreach (['Bus pass', 'Fuel', 'Taxi'] as $i => $desc) {
                $add('expense', 'Transport', mt_rand(10, 60), $desc, 4 + $i * 9);
            }
            $add('expense', 'Shopping', mt_rand(30, 220), 'Clothes / gadgets', mt_rand(5, 24));
            $add('expense', 'Entertainment', mt_rand(10, 60), 'Movies & streaming', mt_rand(5, 24));
            if (mt_rand(0, 100) > 55) {
                $add('expense', 'Health', mt_rand(20, 120), 'Pharmacy / clinic', mt_rand(5, 24));
            }
            if (mt_rand(0, 100) > 65) {
                $add('expense', 'Education', mt_rand(25, 80), 'Online course', mt_rand(5, 24));
            }
        }

        $month = now()->format('Y-m');
        foreach ([['Food & Dining', 400], ['Transport', 120], ['Shopping', 150], ['Entertainment', 80]] as [$name, $amount]) {
            $user->budgets()->create([
                'category_id' => $cat($name, 'expense'),
                'month' => $month,
                'amount' => $amount,
            ]);
        }
    }
}
