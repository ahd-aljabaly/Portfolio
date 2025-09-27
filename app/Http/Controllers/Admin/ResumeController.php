<?php

namespace App\Http\Controllers\Admin;

use App\Models\Resume;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ResumeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $resumes = Resume::all();
        return view('admin.resume.index', compact('resumes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.resume.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->except('_method', '_token' , 'extra_keys', 'extra_values');

        if($request->details){
            $data['details'] = array_filter($request->details);
        }

        $extra = [];
        if($request->extra_keys && $request->extra_values){
            foreach($request->extra_keys as $i => $key){
                if ($key != '') $extra[$key] = $request->extra_values[$i];
                
            }
        }
        $data['extra_info'] = $extra;

        Resume::create($data);
        flash()->success('Resume Created Successfully');
        return redirect()->route('admin.resume.index');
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
    public function edit(string $id)
    {
        $resume = Resume::findOrFail($id);
        return view('admin.resume.edit', compact('resume'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->except('_method', '_token');
        $resume = Resume::findOrFail($id);

            // تحويل Details لمصفوفة JSON
        if ($request->details) {
        $data['details'] = array_filter($request->details);
         }

        // تحويل Extra Info لمصفوفة JSON
        $extra = [];
        if ($request->extra_keys && $request->extra_values) {
            foreach ($request->extra_keys as $i => $key) {
                if ($key != '') $extra[$key] = $request->extra_values[$i];
            }
        }
        $data['extra_info'] = $extra;

            $resume->update($data);
            flash()->success('Resume Updated Successfully');
            return redirect()->route('admin.resume.index');
        }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $resume = Resume::findOrFail($id);
        $resume->delete();
        flash()->success('Resume Deleted Successfully');
        return redirect()->route('admin.resume.index');
    }
}
