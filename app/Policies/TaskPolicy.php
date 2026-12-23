<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function view(User $user, Task $model): bool
    {
        return $user->id === $model->user_id;
    }

    public function update(User $user, Task $model): bool
    {
        return $this->view($user, $model);
    }

    public function delete(User $user, Task $model): bool
    {
        return $this->update($user, $model);
    }
}
