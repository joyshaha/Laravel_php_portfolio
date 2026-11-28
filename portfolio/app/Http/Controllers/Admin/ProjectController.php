<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        # Display a list of all projects
        $projects = Project::latest()->get();
        return view('admin.projects.index', ['projects' => $projects]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        // Project::create($request->all());
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'github_link' => 'nullable|url',
            'live_url' => 'nullable|url',
        ]);

        if ($request->hasFile('image_path')) {
            $validatedData['image_path'] = $request->file('image_path')->store('projects', 'public');
        }

        Project::create($validatedData);

        return redirect('/admin/projects')->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    // public function show(Project $project)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('admin.projects.edit', ['project' => $project]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'github_link' => 'nullable|url',
            'live_url' => 'nullable|url',
        ]);

        if ($request->hasFile('image_path')) {
            if ($project->image_path) {
                // Delete the old image if it exists
                Storage::disk('public')->delete($project->image_path);
            }
            $validatedData['image_path'] = $request->file('image_path')->store('projects', 'public');
        }

        $project->update($validatedData);

        return redirect('/admin/projects')->with('success', 'Project updated successfully.');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        if ($project->image_path) {
            // Delete the image if it exists
            Storage::disk('public')->delete($project->image_path);
        }

        $project->delete();

        return redirect('/admin/projects')->with('success', 'Project deleted successfully.');
    }
}
