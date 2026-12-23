<?php

namespace App\Services;

use App\Models\BudgetCycle;

class BudgetCalculationService
{
    public function calculate(BudgetCycle $cycle): array
    {
        // Work in hundredths, rounding only when presenting the daily share.
        $minor = static fn ($value) => (int) round((float) $value * 100);
        $available = $minor($cycle->incoming_amount) - $minor($cycle->savings_allocation) - $minor($cycle->fixed_bills_allocation);
        $categories = $cycle->expenses()->selectRaw('category, SUM(amount) as total')->groupBy('category')->orderByDesc('total')->pluck('total', 'category');
        $spent = $categories->sum($minor);
        $days = max(1, (int) today()->diffInDays($cycle->end_date, false) + 1);
        $left = $available - $spent;
        $duration = $cycle->start_date->diffInDays($cycle->end_date) + 1;

        return ['spendable_amount' => $available / 100, 'total_expenses_in_cycle' => $spent / 100, 'balance' => $left / 100, 'remaining_days' => $days, 'daily_safe_budget' => round($left / $days / 100, 2), 'status' => $left < 0 ? 'over_budget' : ($left == 0 || $left / $days < 0.8 * $available / $duration ? 'warning' : 'safe'), 'categories' => $categories];
    }
}
