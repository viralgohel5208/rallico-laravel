<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Slider;

class SliderController extends Controller
{
    public function index(){
        $slider = Slider::orderBy( 'id', 'DESC')->get();
        return view('auth.slider',compact('slider'));
    }

    public function slider(Request $request){
        $request->validate([
            'file' => 'required|mimes:png,jpg,jpeg|max:5120'
        ]);
        try{

            $image_folder = public_path('uploads/slider/');

            $name = now()->timestamp."-{$request->file->getClientOriginalName()}";
            // $path = $request->file('file')->storeAs('files', $name, 'public');

            $request->file->move($image_folder, $name);
            $data['file'] = $name;

            Slider::create($data);

            // Slider::create([
            //     'file'=> "public/storage/{$path}"
            // ]);
            return redirect()->back()->with('success','Image Upload Successfully!!');
        }catch(\Exception $e){ 
            return redirect()->back()->with('error','Something goes wrong while uploading file!');
        }
    }
    public function destroy(Request $request, $id){
        $Slider = Slider::where('id', $id);
        $image = $Slider->first();

        $image_path = public_path('uploads/slider/'.$image->file.'');
        if(file_exists($image_path)) {
            @unlink($image_path);
        }
        $Slider->delete();
        return redirect()->route('slider')->with('success','Image deleted successfully');
    }
}
