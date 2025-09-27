<?php

namespace App\Http\Controllers\Admin;

use App\Models\Project;
use Illuminate\Support\Str;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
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


        $request->validate([
            'title' => 'required|string|max:255',
            'main_image' => 'required|image',
        ]);

        
        $slug = Str::slug($request->title);
        $orginalSlug = $slug;
        $count = 1;

        while (Project::where('slug', $slug)->exists()) {
            $slug = $orginalSlug . '-' . $count;
            $count++;
        }


         $projectData  =([
            'title' => $request->title,
            'slug' => $slug,
            // 'main_image' => $request->file('main_image')->store('', 'custom'),
            'description' => $request->description,
            'client' => $request->client,
            'project_date' => $request->project_date,
            'project_url' => $request->project_url,
        ]);

         if ($request->hasFile('main_image')) {
        $projectData['main_image'] = $request->file('main_image')->store('', 'custom');
    }

    $project = Project::create($projectData);

        if($request->hasFile('images')){
            foreach($request->file('images') as $image){
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image' => $image->store('', 'custom'),
                ]);
            }
        }

        flash()->success('Project created successfully!');
        return redirect()->route('admin.projects.index');

        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'main_image' => 'nullable|image',
        ]);

        $project = Project::findOrFail($id);

        $slug = Str::slug($request->title);
        $orginalSlug = $slug;
        $count = 1;

        while (Project::where('slug', $slug)->exists()) {
            $slug = $orginalSlug . '-' . $count;
            $count++;
        }


        $project->update([
            'title' => $request->title,
            'slug' => $slug,
            'description' => $request->description,
            'client' => $request->client,
            'project_date' => $request->project_date,
            'project_url' => $request->project_url,
        ]);

        if($request->hasFile('main_image')){
            $project->update([
                'main_image' => $request->file('main_image')->store('', 'custom')
            ]);
        }

        if($request->hasFile('images')){
            foreach($request->file('images') as $image){
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image' => $image->store('', 'custom'),
                ]);
            }
        }
        flash()->success('Project updated successfully!');
        return redirect()->route('admin.projects.index');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        flash()->success('Project Deleted Successfully!');
        return redirect()->route('admin.projects.index');
    }
}
