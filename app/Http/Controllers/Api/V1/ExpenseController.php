<?php

namespace App\Http\Controllers\Api\V1;

class ExpenseController extends \App\Http\Controllers\Web\ExpenseController
{
    protected function result($expense, $summary, $code)
    {
        return response()->json(compact('expense', 'summary'), $code);
    }
}
