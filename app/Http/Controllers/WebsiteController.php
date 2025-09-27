<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Skill;
use App\Models\Resume;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function index(){

        $projects = Project::with('images')->latest()->take(6)->get();
        $testimonials = Testimonial::all();
        $services = Service::all();
        $resumes = Resume::all();
        $skills = Skill::all();
        $about = About::first();
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('index',compact('settings', 'about', 'skills', 'resumes', 'services', 'testimonials', 'projects'));
    }

    public function contact_save(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($request->only('name', 'email', 'message'));

        flash()->success('Your message has been sent successfully!');
        return redirect()->back();
    }

    public function show_project(Project $project){
        $project->load('images');
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('project-details', compact('project', 'settings'));
    }
}
