<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index(){
        $gallery = Gallery::orderBy( 'id', 'DESC')->get();
        return view('auth.gallery',compact('gallery'));
    }

    public function gallery(Request $request){
        $request->validate([
            'file' => 'required|mimes:png,jpg,jpeg|max:5120',
            'name' => 'required'
        ]);

        try{
            $name = now()->timestamp.".{$request->file->getClientOriginalName()}";
            $path = $request->file('file')->storeAs('files', $name, 'public');

            Gallery::create([
                'file'=> "storage/{$path}",
                'name'=> $request->name
            ]);
 
            return redirect()->back()->with('success','Image Upload Successfully!!');
        }catch(\Exception $e){ 
            //echo  $e->getMessage();
            return redirect()->back()->with('error','Something goes wrong while uploading file!');
        }
    }
    public function destroy(Request $request, $id)
    {
        $Gallery = Gallery::where('id', $id);


        $image = $Gallery->first();

        if(file_exists($image->file)){
            
            @unlink($image->file);
        } 
        $Gallery->delete();
        return redirect()->route('gallery')
                        ->with('success','Image deleted successfully');
    }
}
