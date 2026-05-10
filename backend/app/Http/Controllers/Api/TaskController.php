<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Cache;

class TaskController extends Controller
{
    // GET /api/tasks
    public function index()
{
    $tasks = Cache::remember('tasks.index', 60, function () {
        return \App\Models\Task::all()->toArray(); // 🔥 important
    });

    return response()->json($tasks);
}

    // POST /api/tasks
    public function store(Request $request)
    {
        $task = Task::create($request->all());

        Cache::forget('tasks.index');

        return response()->json($task, 201);
    }

    // GET /api/tasks/{id}
    public function show($id)
    {
        $task = Task::findOrFail($id);

        return response()->json($task, 200);
    }

    // PUT /api/tasks/{id}
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->update($request->all());

        Cache::forget('tasks.index');

        return response()->json($task, 200);
    }

    // DELETE /api/tasks/{id}
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        Cache::forget('tasks.index');

        return response()->json(null, 204);
    }
}
