<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['amount', 'category', 'note', 'spent_on'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $casts = ['spent_on' => 'date:Y-m-d'];

    public function cycle()
    {
        return $this->belongsTo(BudgetCycle::class, 'budget_cycle_id');
    }
}
