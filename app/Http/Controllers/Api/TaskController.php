<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks()
            ->orderBy('id')
            ->paginate(10);

        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $data['is_completed'] = false;

        $task = $request->user()->tasks()->create($data);

        return response()->json($task, 201);
    }

    public function show(Request $request, string $id)
    {
        $task = $request->user()->tasks()->findOrFail($id);

        return response()->json($task);
    }

    public function update(Request $request, string $id)
    {
        $task = $request->user()->tasks()->findOrFail($id);

        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'is_completed' => 'sometimes|boolean',
        ]);

        $task->update($data);

        return response()->json($task);
    }

    public function destroy(Request $request, string $id)
    {
        $task = $request->user()->tasks()->findOrFail($id);

        $task->delete();

        return response()->noContent();
    }
}