<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Price;

class PriceController extends Controller
{
    public function index(){
        $price = Price::where("category","!=","promember")->orderBy( 'id', 'DESC')->get();
        return view('auth.priceList',compact('price'));
    }
    public function proPrice(){
        $price = Price::where("category","=","promember")->orderBy( 'id', 'DESC')->get();
        return view('auth.pricePromember',compact('price'));
    }

    public function priceList(Request $request){
        $request->validate([ 
            'category' => 'required',
            'size' => 'required',
            'price' => 'required',
        ]);

        try{
            Price::create([  
                'category' => $request->category,
                'size' => $request->size,
                'new_price' => $request->price,
            ]);
 
            return redirect()->back()->with('success','Price Added Successfully!!');
        }catch(\Exception $e){ 
            //echo  $e->getMessage();
            return redirect()->back()->with('error','Something goes wrong!');
        }
    }
    public function pricePromember(Request $request){
        $request->validate([ 
            'old_price' => 'required',
            'size' => 'required',
            'price' => 'required',
        ]);

        try{
            Price::create([  
                'category'=>'promember',
                'size' => $request->size,
                'old_price' => $request->old_price,
                'new_price' => $request->price,
            ]);
 
            return redirect()->back()->with('success','Price Added Successfully!!');
        }catch(\Exception $e){ 
            //echo  $e->getMessage();
            return redirect()->back()->with('error','Something goes wrong!');
        }
    }
     
    public function destroy(Request $request, $id)
    {
        $Price = Price::where('id', $id); 
        $image = $Price->first();         
        $Price->delete();
        return redirect()->back()->with('success','Record deleted successfully');
    }
}
