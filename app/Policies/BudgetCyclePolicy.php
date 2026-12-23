<?php

namespace App\Policies;

use App\Models\BudgetCycle;
use App\Models\User;

class BudgetCyclePolicy
{
    public function view(User $user, BudgetCycle $model): bool
    {
        return $user->id === $model->user_id;
    }

    public function update(User $user, BudgetCycle $model): bool
    {
        return $this->view($user, $model) && $model->editable();
    }

    public function delete(User $user, BudgetCycle $model): bool
    {
        return $this->update($user, $model);
    }
}
