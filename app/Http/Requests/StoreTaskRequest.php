<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ! $this->route('task') || $this->user()->can('update', $this->route('task'));
    }

    public function rules(): array
    {
        return ['title' => 'required|string|max:150', 'course' => 'required|string|max:100', 'estimated_hours' => 'required|decimal:0,2|min:0.01|max:9999', 'priority' => 'required|in:low,medium,high', 'due_at' => 'required|date_format:Y-m-d\\TH:i,Y-m-d H:i:s', 'status' => 'required|in:todo,in_progress,done'];
    }
}
