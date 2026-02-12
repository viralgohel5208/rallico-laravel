<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProMemberReg;
use App\Models\Pages;
use App\Models\Price;

class ProMemberRegController extends Controller
{
    public function createForm(Request $request) {

        $page_slug = "price";
        $page_name = ucfirst( str_replace("-"," ", $page_slug));
        $sections = Pages::select('*')->Where('page_id', $page_slug)->get();// ($id);
        $section = array();
        foreach ($sections as $key => $value) {
             $section[$value->section_name] = $value->value;
        } 

        $price = Price::where("category","=","promember")->orderBy( 'id', 'DESC')->get();
        return view('pro-member-form', compact('section','price','page_name'));
    }
    // Store Contact Form data
    public function ProMemberForm(Request $request) {
        // Form validation

        //dd($request);

        //echo $request->gender ;exit;
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email',
            'profession' => 'required',
            'mobile' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'state' => 'required',
            'city' => 'required',
            'address' => 'required',
            'pincode' => 'required',
            'gender' => 'required',
            'birthdate' => 'required',
            //'same_address' => '',
             'g-recaptcha-response' => 'required|captcha',
        ]);
        //$request->profession = implode(", ",$request->profession);
        //$request->birthdate = $request->birthdate['d']."/".$request->birthdate['m']."/".$request->birthdate['y'];
        //$request->same_address = 

        //  Store data in database
        //dd($request->all());
        promemberreg::create(array(
                  "name" =>  $request->name,
                  "email" =>  $request->email,
                  "profession" => implode(", ",$request->profession),
                  "mobile" =>  $request->mobile,
                  "state" =>  $request->state,
                  "city" => $request->city,
                  "address" =>  $request->address,
                  "pincode" =>  $request->pincode,
                  "gender" =>  $request->gender,
                  "birthdate" => $request->birthdate['y']."/".$request->birthdate['m']."/".$request->birthdate['d'] ,
                  "same_address" => ( isset($request->same_address)) ? 1 : 0 ,
            ));
        // 
        return back()->with('success', 'We have received your message and would like to thank you for writing to us.');
    }
}
