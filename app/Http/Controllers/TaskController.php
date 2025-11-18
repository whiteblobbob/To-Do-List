<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'task' => 'required|string|max:255'
        ]);

        $user = Auth::user();

        $task = Task::create([
            'user_id' => $user->id,
            'task' => $request['task']
        ]);

        return response()->json([
            'message' => 'Task created.',
            'data' => $task
        ], 200);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|string'
        ]);

        $task = Task::find($request['id']);

        if (!$request) {
            return response()->json([
                'message' => 'Task not found.'
            ], 404);
        }

        $user = Auth::user();

        if ($user->id != $task->user_id) {
            return response()->json([
                'message' => 'Forbidden.'
            ], 403);
        }

        $task->delete();

        return response()->json([
            'message' => 'Task deleted.'
        ], 200);
    }
}
