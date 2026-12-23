<?php

namespace App\Http\Controllers\Api\V1;

class TaskController extends \App\Http\Controllers\Web\TaskController
{
    protected function listing($tasks)
    {
        return response()->json($tasks);
    }

    protected function result($task, $code)
    {
        return $task ? response()->json($task, $code) : response()->noContent();
    }
}
