<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExpenseRequest;
use App\Models\BudgetCycle;
use App\Models\Expense;
use App\Services\BudgetCalculationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ExpenseController extends Controller
{
    public function __construct(protected BudgetCalculationService $service) {}

    public function store(StoreExpenseRequest $r, BudgetCycle $cycle)
    {
        return $this->change($cycle, new Expense, $r->validated(), 201);
    }

    public function update(StoreExpenseRequest $r, Expense $expense)
    {
        return $this->change($expense->cycle, $expense, $r->validated(), 200);
    }

    public function destroy(Expense $expense)
    {
        Gate::authorize('delete', $expense);

        return $this->change($expense->cycle, $expense, null, 200);
    }

    private function change($cycle, $expense, $data, $code)
    {
        return DB::transaction(function () use ($cycle, $expense, $data, $code) {
            $cycle = BudgetCycle::lockForUpdate()->findOrFail($cycle->id);
            Gate::authorize('update', $cycle);
            if ($data === null) {
                $expense->delete();
                $expense = null;
            } else {
                $expense->fill($data);
                $expense->user_id = $cycle->user_id;
                $cycle->expenses()->save($expense);
            }

            return $this->result($expense, $this->service->calculate($cycle), $code);
        });
    }

    protected function result($expense, $summary, $code)
    {
        return back()->with('message','Saldo dan target harian diperbarui.');
    }
}
