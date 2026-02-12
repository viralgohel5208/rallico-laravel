<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Infodesk;

class InfodeskController extends Controller
{
    public function index(){ 
        $infodesk = Infodesk::orderBy( 'id', 'DESC')->get(); 

        $values = array();
        $values['id'] = '';
        $values['category'] = "";
        $values['question'] = "";
        $values['answer'] = "";

        return view('auth.infodesk.index',compact('infodesk','values'));
    }

    public function Infodesk(Request $request){
        $request->validate([
            'category' => 'required',
            'question' => 'required',
            'answer' => 'required',
        ]);

        try{ 
            $data = [
                    'category'=> $request->category,
                    'question'=> $request->question,
                    'answer'=> $request->answer,
                ];

            if($request->id){
                $Infodesk = Infodesk::where('id', $request->id) ; 
                $Infodesk->update($data);
            }else
            {
                Infodesk::create($data);
            } 
 
             return redirect()->route('Infodesk')->with('success','Question Edited/Added Successfully!!');
        }catch(\Exception $e){ 
            //echo  $e->getMessage();
            return redirect()->back()->with('error','Something goes wrong while uploading file!');
        }
    }

    public function edit(Request $request, $id)
    {
        $Infodesk_details = Infodesk::where('id', $id)->first();

        $values = array();
        $values['id'] = $Infodesk_details->id;
        $values['category'] = $Infodesk_details->category;
        $values['question'] = $Infodesk_details->question;
        $values['answer'] = $Infodesk_details->answer;


        $infodesk = Infodesk::orderBy( 'id', 'DESC')->get(); 
        return view('auth.infodesk.index',compact('infodesk','values'));

    }
    public function destroy(Request $request, $id){
        $Infodesk = Infodesk::where('id', $id);
        
        $Infodesk->delete();
        return redirect()->route('Infodesk')
                        ->with('success','Question deleted successfully');
    }
}
