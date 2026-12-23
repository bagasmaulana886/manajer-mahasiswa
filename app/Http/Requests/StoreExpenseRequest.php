<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('expense') ?? $this->cycle());
    }

    public function rules(): array
    {
        return ['amount' => 'required|decimal:0,2|min:0.01|max:999999999999', 'category' => 'required|string|max:60', 'note' => 'nullable|string|max:500', 'spent_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:today', 'after_or_equal:'.$this->cycle()->start_date->toDateString(), 'before_or_equal:'.$this->cycle()->end_date->toDateString()]];
    }

    public function cycle()
    {
        return $this->route('cycle') ?? $this->route('expense')->cycle;
    }
}
