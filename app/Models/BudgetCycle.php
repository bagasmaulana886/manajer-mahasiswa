<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetCycle extends Model
{
    protected $fillable = ['cycle_type', 'start_date', 'end_date', 'incoming_amount', 'savings_allocation', 'fixed_bills_allocation', 'currency'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $casts = ['start_date' => 'date:Y-m-d', 'end_date' => 'date:Y-m-d', 'closed_at' => 'datetime'];

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function scopeActive($q)
    {
        return $q->whereNull('closed_at')->where('start_date', '<=', today()->toDateString())->where('end_date', '>=', today()->toDateString());
    }

    public function editable()
    {
        return ! $this->closed_at && $this->end_date->gte(today()) && $this->start_date->lte(today());
    }

    public function money($amount)
    {
        return ($this->currency === 'IDR' ? 'Rp ' : $this->currency.' ').number_format($amount, $this->currency === 'IDR' && floor($amount) == $amount ? 0 : 2, ',', '.');
    }
}
