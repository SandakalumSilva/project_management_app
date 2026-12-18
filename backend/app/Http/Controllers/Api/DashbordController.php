<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class DashbordController extends Controller
{
    public function stats(){
        $allProjects = Project::count();
        $allTasks = Task::count();

        return response()->json([
            "project_count" => $allProjects,
            "task_count" => $allTasks
        ]);
    }
}
