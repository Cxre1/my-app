<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks()
            ->when($request->filled('search'), fn ($q) =>
                $q->where('title', 'like', '%' . $request->search . '%'))
            ->when($request->filled('status'), fn ($q) =>
                $q->where('is_completed', $request->status))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('tasks', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $task = new Task();
        $task->title = $request->title;
        $task->description = $request->description;
        $task->is_completed = false;
        $task->user()->associate($request->user());
        $task->save();

        return redirect()->back();
    }

    public function update(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $task->title = $request->title;
        $task->description = $request->description;
        $task->save();

        return redirect()->back();
    }

    public function destroy(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        $task->delete();

        return redirect()->back();
    }

    public function toggle(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        $task->is_completed = !$task->is_completed;
        $task->save();

        return redirect()->back();
    }
}