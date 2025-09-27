<?php

namespace App\Http\Controllers\Admin;

use App\Models\About;
use App\Models\Contact;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    public function index()
    {
        
        return view('admin.index');
    }

    public function settings(){

         $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings', compact('settings'));
    }

    public function settings_save(Request $request){

        $data = $request->except('_method', '_token');
        if($request->hasFile('image')){
            $data['image'] = $request->file('image')->store('uploads', 'custom');
        }

        foreach($data as $key => $value){
            Setting::updateOrCreate([
                'key' => $key,
            ],[
                'value' => $value,
            ]);
        }

        flash()->success('Settings Created Successfully');
        return redirect()->back();
    }

    public function about(){
        $about = About::first() ?? new About();
        return view('admin.about', compact('about'));
    }

    public function about_save(Request $request){
        $data = $request->except('_method', '_token');
        if($request->hasFile('image')){
            $data['image'] = $request->file('image')->store('uploads', 'custom');
        }

        $about = About::first();
        if($about){
            $about->update($data);
        }else{
            About::create($data);
        }

        flash()->success('About Created Successfully');
        return redirect()->back();
    }

    public function contact_messages(){
        $messages = Contact::latest()->get();
        return view('admin.messages.contact_messages', compact('messages'));
    }


    public function contact_messages_reply(Request $request, $id){
        $message = Contact::findOrFail( $id );
        Mail::to($message->email)->send(new ContactReply($message->name, $request->reply));
        flash()->success('Reply Message and Successfully');
        return redirect()->back();

    }

     public function contact_messages_show($id){
        $message = Contact::findOrFail($id);
        $message->update([
            'is_open' => true,
        ]);

        return view('admin.messages.contact_message_show', compact('message'));
    }

    public function contact_messages_destroy($id){
        $message = Contact::findOrFail($id);
        $message->delete();

        flash()->success('Message deleted successfully');
        return redirect()->back();
    }
}
