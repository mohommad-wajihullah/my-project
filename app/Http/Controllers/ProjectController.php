<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Show a listing of projects
    public function index()
    {
        $project = Project::all();
        return view('projects.index',['projects'=>$project]);
    }

    // Show the form for creating a new project
    public function create()
    {
        return view('projects.create');
    }

    // Store a newly created project in storage
   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'roll_number' => 'required|string|max:255',
        'class' => 'required|string|max:255',
    ]);

    Project::create($validated);

    return redirect()->route('projects.index')->with('success', 'Project created successfully.');
}
    // Display the specified project
    public function show($id)
    {
        $project = Project::findOrFail($id);
        return view('projects.show', ['projects'=>$project]);
    }

    // Show the form for editing the specified project
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('projects.edit', ['projects'=>$project]);
    }

    // Update the specified project in storage
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'roll_number' => 'required|string|max:255',
            'class' => 'required|string|max:255',
        ]);

        $project = Project::findOrFail($id);
        $project->update($validated);

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    // Remove the specified project from storage
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
}
