<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\User;

class ExpensePolicy
{
    public function view(User $user, Expense $model): bool
    {
        return $user->id === $model->user_id;
    }

    public function update(User $user, Expense $model): bool
    {
        return $this->view($user, $model) && $model->cycle->editable();
    }

    public function delete(User $user, Expense $model): bool
    {
        return $this->update($user, $model);
    }
}
