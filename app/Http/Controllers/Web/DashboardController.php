<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BudgetCalculationService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $r, BudgetCalculationService $service)
    {
        $cycle = $r->user()->activeCycle();
        $summary = $cycle ? $service->calculate($cycle) : null;
        $tasks = $r->user()->tasks()->where('status', '!=', 'done')->timeline()->limit(4)->get();

        return view('dashboard', compact('cycle', 'summary', 'tasks'));
    }
}
