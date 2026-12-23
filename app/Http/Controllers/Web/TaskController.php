<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function create()
    {
        return view('tasks.create');
    }

    public function index(Request $r)
    {
        $r->validate(['status' => 'nullable|in:todo,in_progress,done']);
        $tasks = $r->user()->tasks()->when($r->status, fn ($q, $s) => $q->where('status', $s))->timeline()->paginate(20)->withQueryString();

        return $this->listing($tasks);
    }

    protected function listing($tasks)
    {
        return view('tasks.index', compact('tasks'));
    }

    public function store(StoreTaskRequest $r)
    {
        return $this->result($r->user()->tasks()->create($r->validated()), 201);
    }

    public function update(StoreTaskRequest $r, Task $task)
    {
        $task->update($r->validated());

        return $this->result($task, 200);
    }

    public function toggleStatus(Task $task)
    {
        Gate::authorize('update', $task);
        $task->update(['status' => $task->status === 'done' ? 'todo' : 'done']);

        return $this->result($task, 200);
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);
        $task->delete();

        return $this->result(null, 204);
    }

    protected function result($task, $code)
    {
        return to_route('tasks.index')->with('message', $task ? 'Tugas disimpan.' : 'Tugas dihapus.');
    }
}
