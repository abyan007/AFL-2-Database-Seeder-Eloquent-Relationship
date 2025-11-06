<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    
    public function index()
    {
        $items = Project::with('skills', 'user')->latest()->get();
        return view('Project', ['projects' => $items]);
    }

    
    public function show(Project $project)
    {
        $project->load('skills', 'user');
        return view('project_show', ['project' => $project]);
    }
}
