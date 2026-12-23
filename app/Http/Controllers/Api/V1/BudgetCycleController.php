<?php

namespace App\Http\Controllers\Api\V1;

class BudgetCycleController extends \App\Http\Controllers\Web\BudgetCycleController
{
    protected function listing($cycles)
    {
        return response()->json($cycles);
    }

    protected function detail($cycle, $summary, $expenses)
    {
        return response()->json(compact('cycle', 'summary', 'expenses'));
    }

    protected function saved($cycle, $code)
    {
        return response()->json(['cycle' => $cycle, 'summary' => $this->service->calculate($cycle)], $code);
    }
}
