<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
  public function index()
  {
    return response()->json(Task::all());
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'title' => 'required|string|max:255',
      'description' => 'nullable|string',
      'status' => 'required|string|in:pending,in_progress,done',
    ]);

    $task = Task::create($validated);

    return response()->json($task, 201);
  }

  public function show(Task $task)
  {
    return response()->json($task);
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, Task $task)
  {
    $validated = $request->validate([
      'title' => 'sometimes|required|string|max:255',
      'description' => 'nullable|string',
      'status' => 'sometimes|required|string|in:pending,in_progress,done',
    ]);

    $task->update($validated);

    return response()->json($task);
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(Task $task)
  {
    $task->delete();

    return response()->json(['message' => 'Task deleted']);
  }
}
