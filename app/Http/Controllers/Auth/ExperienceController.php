<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Experience;

class ExperienceController extends Controller
{
    public function index(){
        $experience = Experience::orderBy( 'id', 'DESC')->get();
        return view('auth.experience',compact('experience'));
    }

    public function experience(Request $request){
        $request->validate([
            'file' => 'required|mimes:png,jpg,jpeg|max:2048',
            //'name' => 'required'
        ]);

        try{
            $name = now()->timestamp.".{$request->file->getClientOriginalName()}";
            $path = $request->file('file')->storeAs('files', $name, 'public');

            Experience::create([
                'file'=> "storage/{$path}",
                //'name'=> $request->name
            ]);
 
            return redirect()->back()->with('success','Image Upload Successfully!!');
        }catch(\Exception $e){ 
            //echo  $e->getMessage();
            return redirect()->back()->with('error','Something goes wrong while uploading file!');
        }
    }
    public function destroy(Request $request, $id)
    {
        $Experience = Experience::where('id', $id);


        $image = $Experience->first();

        if(file_exists($image->file)){
            
            @unlink($image->file);
        } 
        $Experience->delete();
        return redirect()->route('experience')
                        ->with('success','Image deleted successfully');
    }
}
