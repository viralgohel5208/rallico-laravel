<?php

namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\Pages;
use App\Models\MemoryWall;
    

class PagesController extends Controller
{
    public function page(){   
        $pages = Pages::groupBy('page_id')->orderBy("p_ordr","ASC")->get();
        return view('auth.pages',compact('pages'));
    }

    public function pageEdit($id){   
        $page_name = ucfirst( str_replace("-"," ", $id));
        $sections = Pages::select('*')->Where('page_id', $id)->orderBy("ordr","ASC")->get();// ($id);
        return view('auth.editPage', compact('sections','page_name'));
    }

    public function pageUpdate(Request $request, $id){    
        $page_name = ucfirst( str_replace("-"," ", $id));

        $input = $request->all();
        if(isset( $input['fields']) && !empty($input['fields'])){
            foreach($input['fields'] as $key => $field){
                $update = array();
                
                if($field['type']=="text-area")
                {
                    $update['value'] = $field['value']; 

                }elseif($field['type']=="text"){
                    $update['value'] = $field['value']; 

                }elseif($field['type']=="image" || $field['type']=="video"){

                    if ($images = $request->file()) {  
                        foreach($images as $image){
                            if(isset($image[$key]['value'])){

                                $img = $image[$key]['value'] ; 

                                $destinationPath = 'uploads/';
                                //$profileImage = str_random(5)."-".date('YmdHis') ."-".str_random(3).".".$img->getClientOriginalExtension();
                                $profileImage =  rand()."_".date('YmdHis') ."_".$img->getClientOriginalName();
                                $img->move($destinationPath, $profileImage);
                                $update['value'] = $profileImage; 

                                if(isset($field['oldimg']) && file_exists( 'uploads/' . $field['oldimg'] )){
                                    @unlink( 'uploads/' . $field['oldimg'] );
                                }
                            }
                        } 
                    }  
                } 
                $sections = Pages::where('page_id', $id)->where('section_name', $key); 
                $sections->update($update);
            }
        }
        return redirect()->route('pages')->with('success', $page_name.' page Updated Successfully.');
    }

    public function memoryWallEdit(Request $request){
        $page_name = "Memory Wall";
        $data = MemoryWall::where('id', 1)->first();
        return view('auth.memoryWallEdit', compact('page_name', 'data'));
    }

    public function memoryWallUpdate(Request $request){
        $page_name = "Memory Wall";
        $id = $request->id;
        $image_folder = public_path('uploads/');

        $mWall = MemoryWall::where('id', $request->id)->first();

        //Sec_One
        $mWall->sec_one_heading = $request->sec_one_heading;
        $mWall->sec_one_sub_heading = $request->sec_one_sub_heading;
        if(isset($request->sec_one_video) && !empty($request->sec_one_video)) {
            $imageName = time().'.'.$request->sec_one_video->extension();  
            $request->sec_one_video->move($image_folder, $imageName);
            $mWall->sec_one_video = $imageName;
        }

        //Sec_Two
        $mWall->sec_two_heading = $request->sec_two_heading;
        if(isset($request->sec_two_image) && !empty($request->sec_two_image)) {
            $imageName = time().'.'.$request->sec_two_image->extension();  
            $request->sec_two_image->move($image_folder, $imageName);
            $mWall->sec_two_image = $imageName;
        }

        //Sec_Three
        $mWall->sec_three_heading = $request->sec_three_heading;
        $mWall->sec_three_sub_heading = $request->sec_three_sub_heading;
        $mWall->sec_three_steps = $request->sec_three_steps;
        if(isset($request->sec_three_image) && !empty($request->sec_three_image)) {
            $imageName = time().'.'.$request->sec_three_image->extension();  
            $request->sec_three_image->move($image_folder, $imageName);
            $mWall->sec_three_image = $imageName;
        }
        
        //Sec_Four
        $mWall->sec_four_heading = $request->sec_four_heading;
        $mWall->sec_four_sub_heading = $request->sec_four_sub_heading;
        if(isset($request->sec_four_video) && !empty($request->sec_four_video)) {
            $imageName = time().'.'.$request->sec_four_video->extension();  
            $request->sec_four_video->move($image_folder, $imageName);
            $mWall->sec_four_video = $imageName;
        }
        if(isset($request->sec_four_image1) && !empty($request->sec_four_image1)) {
            $imageName = time().'.'.$request->sec_four_image1->extension();  
            $request->sec_four_image1->move($image_folder, $imageName);
            $mWall->sec_four_image1 = $imageName;
        }
        if(isset($request->sec_four_image2) && !empty($request->sec_four_image2)) {
            $imageName = time().'.'.$request->sec_four_image2->extension();  
            $request->sec_four_image2->move($image_folder, $imageName);
            $mWall->sec_four_image2 = $imageName;
        }

        //Sec_Five
        $mWall->sec_five_heading = $request->sec_five_heading;
        if(isset($request->sec_five_after_image) && !empty($request->sec_five_after_image)) {
            $imageName = time().'.'.$request->sec_five_after_image->extension();  
            $request->sec_five_after_image->move($image_folder, $imageName);
            $mWall->sec_five_after_image = $imageName;
        }
        if(isset($request->sec_five_before_image) && !empty($request->sec_five_before_image)) {
            $imageName = time().'.'.$request->sec_five_before_image->extension();  
            $request->sec_five_before_image->move($image_folder, $imageName);
            $mWall->sec_five_before_image = $imageName;
        }

        //Sec_Six
        $mWall->sec_six_heading = $request->sec_six_heading;
        if(isset($request->sec_six_video) && !empty($request->sec_six_video)) {
            $imageName = time().'.'.$request->sec_six_video->extension();  
            $request->sec_six_video->move($image_folder, $imageName);
            $mWall->sec_six_video = $imageName;
        }

        //Sec_seven
        $mWall->sec_seven_heading = $request->sec_seven_heading;
        $mWall->sec_seven_description = $request->sec_seven_description;
        if(isset($request->sec_seven_video) && !empty($request->sec_seven_video)) {
            $imageName = time().'.'.$request->sec_seven_video->extension();  
            $request->sec_seven_video->move($image_folder, $imageName);
            $mWall->sec_seven_video = $imageName;
        }

        $mWall->update();
        return redirect()->route('memoryWalledit')->with('success', $page_name.' page Updated Successfully.');
    }
}
