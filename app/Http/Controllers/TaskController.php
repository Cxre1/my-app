<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
   public function index(Request $request)
{
$tasks = Task::query()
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
        $task->save();

       return redirect()->back();
}

public function update(Request $request, Task $task)
{
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $task->title = $request->title;
        $task->description = $request->description;
        $task->save();

      return redirect()->back();
    }

    public function destroy(Task $task)
    {
        $task->delete();

       return redirect()->back();
    }

    public function toggle(Task $task)
    {
        $task->is_completed = !$task->is_completed;
        $task->save();

      return redirect()->back();
    }
}