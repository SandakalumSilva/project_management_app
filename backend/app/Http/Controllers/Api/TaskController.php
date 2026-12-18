<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Taskrequest;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::orderBy('id','desc')->with('project')->get();
        return response()->json(['tasks'=>$tasks],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Taskrequest $request)
    {
        $task = Task::create([
            'project_id' => $request->project_id,
            'name'=> $request->name,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status' => $request->status
        ],200);

        return response()->json([
            'message' => 'Task created successfully',
            'task' => $task
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
         if(!$task){
            return response()->json([
                'message' => 'task not found'
            ],404);
        }
       return response()->json(['task'=>$task],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Taskrequest $request, Task $task)
    {
        $task = $task->update([
            'project_id' => $request->project_id,
            'name'=> $request->name,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status' => $request->status
        ]);
         return response()->json([
            'message' => 'Task updated successfuly',
            'task' => $task
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

         return response()->json([
            'message' => 'Task deleted.'
        ],200);
    }
}
