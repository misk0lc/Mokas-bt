<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        return response()->json(Task::all(),200);
    }

    public function show($id)
    {
        $task = Task::findOrFail($id);
        return response()->json($task,200);
    }


    public function store(Request $request)
    {
        //validáció
         $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
         ]);

         //létrehozás
         $task = Task::create($validated);

         //visszatérés
         return response()->json($task,201);
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        //validáció
         $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
         ]);

        $task->update($validated);

        return response()->json($task,200);
    }
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task -> delete();
        return response()->json(['message'=>'Feladat törölve'],200);
    }
}
