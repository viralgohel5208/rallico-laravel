<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Pages;
use App\Models\FilesData;

class ContactUsFormController extends Controller{

    public function createForm(Request $request) {
        $page_slug = "contact";
        $page_name = ucfirst( str_replace("-"," ", $page_slug));
        $sections = Pages::select('*')->Where('page_id', $page_slug)->get();// ($id);
        $section = array();
        foreach ($sections as $key => $value) {
             $section[$value->section_name] = $value->value;
        }
        return view('contact', compact('section','page_name'));
    }


    public function ContactUsForm(Request $request) {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email',
            'mobile' => 'required',
            'city'=>'required',
            'message' => 'required'
         ]);
        $contact = new Contact();
        $contact->name      = $request->name;
        $contact->email     = $request->email;
        $contact->mobile    = $request->mobile;
        $contact->city      = $request->city;
        $contact->message   = $request->message;
        if($contact->save()){
            return response()->json(['success' => true, 'message' => 'CF Form submitted successfully!']);
        }else{
            return response()->json(['success' => false, 'message' => 'Something went wrong!']);
        }
        // Contact::create($request->all());
        // return back()->with('success', 'We have received your message and would like to thank you for writing to us.');
    }

    public function filesDataStore(Request $request) {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email',
            'mobile' => 'required',
            'city'=>'required',
            'message' => 'required'
        ]); 

        $files = new FilesData();
        $files->name      = $request->name;
        $files->email     = $request->email;
        $files->mobile    = $request->mobile;
        $files->city      = $request->city;
        $files->message   = $request->message;

        $image_folder = public_path('uploads/filesdata/');
        if(isset($request->photo) && !empty($request->photo)) {
            $request->validate([
                'photo' => 'required|image|mimes:jpeg,png,jpg,gif',
            ]);
            $imageName = time().'.'.$request->photo->extension();  
            $request->photo->move($image_folder, $imageName);
            $files->myfile = $imageName;
        }
        if($files->save()){
            return response()->json(['success' => true, 'message' => 'CF Form submitted successfully!']);
        }else{
            return response()->json(['success' => false, 'message' => 'Something went wrong!']);
        }
    }
}
