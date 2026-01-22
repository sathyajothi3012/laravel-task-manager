<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
   public function index(Request $request)
{
    $tasks = Task::when($request->search, function ($query) use ($request) {
        $query->where('title', 'like', '%' . $request->search . '%');
    })->latest()->get();

    return view('tasks.index', compact('tasks'));
}


    public function store(Request $request)
    {
      $request->validate([
    'title' => 'required|min:3|max:255'
]);


        Task::create([
            'title' => $request->title
        ]);

        return redirect()->back();
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $task->update([
            'title' => $request->title,
            'is_completed' => $request->has('is_completed')
        ]);

        return redirect('/');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back();
    }
    public function toggle(Task $task)
{
    $task->update([
        'is_completed' => !$task->is_completed
    ]);

    return redirect()->back();
}

}
