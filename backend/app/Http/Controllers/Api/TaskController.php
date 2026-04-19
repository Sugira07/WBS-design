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
        return Task::all();
    });

    return response()->json($tasks);
    }

    // POST /api/tasks
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
            'album_number' => 'required|string'
        ]);

	$task = Task::create($validated);
	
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

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
	    'status' => 'nullable|string',
	    'album_number' => 'sometimes|string'
        ]);

	$task->update($validated);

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
