<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;  
use App\Models\Pages;
use App\Models\Slider;
use App\Models\Gallery;
use App\Models\Experience;
use App\Models\Price;
use App\Models\Infodesk;
use App\Models\Subscribers;
use App\Models\MemoryWall;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */ 

    public function __construct()
    {
        //$this->middleware('auth'); 
    }
 
    public function index(){   
        $page_slug = "home";
        $page_name = ucfirst( str_replace("-"," ", $page_slug));
        $sections = Pages::select('*')->Where('page_id', $page_slug)->get(); 
        $section = array();
        foreach ($sections as $key => $value) {
             $section[$value->section_name] = $value->value;
        } 
        $price = Price::where("category","!=","promember")->orderBy( 'id', 'DESC')->get();
        $slider = Slider::orderBy( 'id', 'DESC')->get();
        return view('welcome', compact('section','slider','price')); 
    }

    public function metalPrint(){   
        $page_slug = "metal-print";
        $page_name = ucfirst( str_replace("-"," ", $page_slug));
        $sections = Pages::select('*')->Where('page_id', $page_slug)->get(); 
        $section = array();
        foreach ($sections as $key => $value) {
             $section[$value->section_name] = $value->value;
        } 
        $slider = Slider::orderBy( 'id', 'DESC')->get();
        $experience = Experience::orderBy( 'id', 'DESC')->get();
        $price = Price::where("category","!=","promember")->orderBy( 'id', 'DESC')->get();
        return view('metal-print', compact('section','slider','experience','price','page_name')); 
    } 

    public function proMember(){
        $page_slug = "pro-member";
        $page_name = ucfirst( str_replace("-"," ", $page_slug));
        $sections = Pages::select('*')->Where('page_id', $page_slug)->get(); 
        $section = array();
        foreach ($sections as $key => $value) {
             $section[$value->section_name] = $value->value;
        } 
        $gallery = Gallery::orderBy( 'id', 'ASC')->get();
        $price = Price::where("category","=","promember")->orderBy( 'id', 'DESC')->get();
        return view('pro-member', compact('section','gallery','price','page_name')); 
    }
    
    public function cubicals(){
        $page_slug = "cubicals";
        $page_name = ucfirst( str_replace("-"," ", $page_slug));
        $sections = Pages::select('*')->Where('page_id', $page_slug)->get(); 
        $section = array();
        foreach ($sections as $key => $value) {
             $section[$value->section_name] = $value->value;
        } 
        return view('cubicals', compact('section','page_name')); 
    }

    public function informationDesk(){
        $page_slug = "information-desk";
        $page_name = ucfirst( str_replace("-"," ", $page_slug));
        $sections = Pages::select('*')->Where('page_id', $page_slug)->get(); 
        $section = array();
        foreach ($sections as $key => $value) {
             $section[$value->section_name] = $value->value;
        } 
        $Infodesk = Infodesk::orderBy( 'id', 'ASC')->get();
        return view('information-desk', compact('section','page_name','Infodesk')); 
    }

    public function splitPannels(){
        $page_slug = "split-pannels";
        $page_name = ucfirst( str_replace("-"," ", $page_slug));
        $sections = Pages::select('*')->Where('page_id', $page_slug)->get(); 
        $section = array();
        foreach ($sections as $key => $value) {
             $section[$value->section_name] = $value->value;
        } 
        return view('split-pannels', compact('section','page_name')); 
    }

    public function memoryWall(){
        $data = MemoryWall::where('id', 1)->first();
        return view('memory-wall', compact('data')); 
    }

    public function sendFile(){
        return view('send-file'); 
    }

    public function SubscribersDataStore(Request $request){
        $sub = Subscribers::where('email', $request->email)->first();
        if(!empty($sub->email)){
            if($sub->email == $request->email){
                return response()->json(['success' => 'already', 'message' => 'You have already subscribed!']);
            }else{
                return response()->json(['success' => false, 'message' => 'Something went wrong!']);
            }
        }else{
            $subscribers = new Subscribers();
            $subscribers->email = $request->email;
            if($subscribers->save()){
                return response()->json(['success' => true, 'message' => 'CF Form submitted successfully!']);
            }else{
                return response()->json(['success' => false, 'message' => 'Something went wrong!']);
            }
        }
    }
}
