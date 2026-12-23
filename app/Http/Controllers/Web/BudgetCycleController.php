<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBudgetCycleRequest;
use App\Models\BudgetCycle;
use App\Models\User;
use App\Services\BudgetCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class BudgetCycleController extends Controller
{
    public function __construct(protected BudgetCalculationService $service) {}

    public function index(Request $r)
    {
        $cycles = $r->user()->cycles()->withSum('expenses', 'amount')->latest('start_date')->paginate(12);

        return $this->listing($cycles);
    }

    protected function listing($cycles)
    {
        return view('cycles.index', compact('cycles'));
    }

    public function create()
    {
        return view('cycles.create');
    }

    public function store(StoreBudgetCycleRequest $r)
    {
        $data = $r->validated();
        $end = Carbon::parse($data['start_date'])->addDays($data['cycle_type'] === 'weekly' ? 6 : 29);
        if (isset($data['end_date']) && $data['end_date'] !== $end->toDateString()) {
            throw ValidationException::withMessages(['end_date' => 'Tanggal akhir tidak sesuai durasi siklus.']);
        }
        if ($end->lt(today())) {
            throw ValidationException::withMessages(['start_date' => 'Pilih siklus yang masih berlangsung.']);
        }
        if (round(($data['savings_allocation'] ?? 0) + ($data['fixed_bills_allocation'] ?? 0), 2) > $data['incoming_amount']) {
            throw ValidationException::withMessages(['incoming_amount' => 'Total alokasi melebihi kiriman.']);
        }
        $data['end_date'] = $end->toDateString();
        $cycle = DB::transaction(function () use ($r, $data) {
            $user = User::lockForUpdate()->findOrFail($r->user()->id);
            if ($user->activeCycle()) {
                throw ValidationException::withMessages(['start_date' => 'Tutup siklus aktif terlebih dahulu.']);
            }

            return $user->cycles()->create($data + ['currency' => $user->currency])->refresh();
        });

        return $this->saved($cycle, 201);
    }

    protected function saved($cycle, $code)
    {
        return to_route('dashboard')->with('message', $code === 201 ? 'Siklus dimulai.' : 'Siklus ditutup dan masuk riwayat.');
    }

    public function show(BudgetCycle $cycle)
    {
        Gate::authorize('view', $cycle);
        $summary = $this->service->calculate($cycle);
        $expenses = $cycle->expenses()->latest('spent_on')->latest('id')->paginate(15);

        return $this->detail($cycle, $summary, $expenses);
    }

    protected function detail($cycle, $summary, $expenses)
    {
        return view('cycles.show', compact('cycle', 'summary', 'expenses'));
    }

    public function close(BudgetCycle $cycle)
    {
        Gate::authorize('update', $cycle);
        $cycle->forceFill(['closed_at' => now()])->save();

        return $this->saved($cycle,200);
    }
}
