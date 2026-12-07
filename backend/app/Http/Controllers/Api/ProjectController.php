<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::orderBy('id','desc')->get();

        return response()->json(['projects'=>$projects],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectRequest $request)
    {
        $project = Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        return response()->json([
            'message' => 'Project created successfully',
            'project' => $project
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        if(!$project){
            return response()->json([
                'message' => 'Project not found'
            ],404);
        }
       return response()->json(['project'=>$project],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectRequest $request, Project $project)
    {
        $project = $project->update([
            'name' => $project->name,
            'description' => $project->description,
            'due_date' => $project->due_date,
        ]);
        return response()->json([
            'message' => 'project updated successfuly',
            'project' => $project
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return response()->json([
            'message' => 'Project deleted.'
        ],200);
    }
}
