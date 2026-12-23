<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBudgetCycleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['cycle_type' => 'required|in:weekly,monthly', 'start_date' => 'required|date_format:Y-m-d|before_or_equal:today', 'end_date' => 'sometimes|date_format:Y-m-d', 'incoming_amount' => 'required|decimal:0,2|min:0.01|max:999999999999', 'savings_allocation' => 'sometimes|decimal:0,2|min:0|max:999999999999', 'fixed_bills_allocation' => 'sometimes|decimal:0,2|min:0|max:999999999999'];
    }
}
