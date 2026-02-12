<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Contact; 
use App\Models\ProMemberReg;
use App\Models\FilesData;

class DashboardController extends Controller
{
    //
    public function __construct(){
        $this->middleware('auth');
    }
    public function index(){ 
        return view('auth.dasboard');
    }

    public function contacts(){
        return view('auth.contacts' );
    }

    public function deleteContacts(Request $request, $id){
        $data = $request->all();
        $contact = Contact::where('id', $id)->first();
        if(!empty($contact)){
            $contact->delete();
            return response()->json(['success' => 'Contact deleted successfully!']);
        }else{
            return response()->json(['error' => 'Record not found!'], 404);
        }
    }

    public function getContacts(Request $request){
        ## Read value
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value
 
        // name records
        $totalRecords = Contact::select('count(*) as allcount')->count();
        $totalRecordswithFilter = Contact::select('count(*) as allcount')
                                ->orWhere('name', 'like', '%' .$searchValue . '%')
                                ->orWhere('email', 'like', '%' .$searchValue . '%')
                                ->orWhere('mobile', 'like', '%' .$searchValue . '%')
                                ->orWhere('city', 'like', '%' .$searchValue . '%')
                                ->orWhere('message', 'like', '%' .$searchValue . '%')->count();

        // Fetch records
        $records = Contact::orderBy($columnName,$columnSortOrder)
               ->orWhere('contacts.name', 'like', '%' .$searchValue . '%')
               ->orWhere('contacts.email', 'like', '%' .$searchValue . '%')
               ->orWhere('contacts.mobile', 'like', '%' .$searchValue . '%')
               ->orWhere('contacts.city', 'like', '%' .$searchValue . '%')
               ->orWhere('contacts.message', 'like', '%' .$searchValue . '%')
              ->select('contacts.*')
              ->skip($start)
              ->take($rowperpage)
              ->get();

        $data_arr = array();

        foreach($records as $record){ 

            $actionButtons = '<button onclick="deleteContact('.$record->id.')" class="btn btn-sm btn-danger">Delete</button>';

            $name = $record->name;
            $email = $record->email;
            $mobile = $record->mobile;
            $city = $record->city;
            $message = $record->message;

           $data_arr[] = array( 
               "name" => $name,
                "email" => $email,
                "mobile" => $mobile,
                "city" => $city,
                "message" => $message,
                "action" => $actionButtons
           );
        }

        $response = array(
           "draw" => intval($draw),
           "iTotalRecords" => $totalRecords,
           "iTotalDisplayRecords" => $totalRecordswithFilter,
           "aaData" => $data_arr
        );

        return response()->json($response); 
    } 

    public function filesData(){
        return view('auth.filesdata' );
    } 

    public function getfilesData(Request $request){
        ## Read value
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value
 
        // name records
        $totalRecords = FilesData::select('count(*) as allcount')->count();
        $totalRecordswithFilter = FilesData::select('count(*) as allcount')
                                ->orWhere('name', 'like', '%' .$searchValue . '%')
                                ->orWhere('email', 'like', '%' .$searchValue . '%')
                                ->orWhere('mobile', 'like', '%' .$searchValue . '%')
                                ->orWhere('city', 'like', '%' .$searchValue . '%')
                                ->orWhere('message', 'like', '%' .$searchValue . '%')->count();

        // Fetch records
        $records = FilesData::orderBy($columnName,$columnSortOrder)
               ->orWhere('files_data.name', 'like', '%' .$searchValue . '%')
               ->orWhere('files_data.email', 'like', '%' .$searchValue . '%')
               ->orWhere('files_data.mobile', 'like', '%' .$searchValue . '%')
               ->orWhere('files_data.city', 'like', '%' .$searchValue . '%')
               ->orWhere('files_data.message', 'like', '%' .$searchValue . '%')
              ->select('files_data.*')
              ->skip($start)
              ->take($rowperpage)
              ->get();

        $data_arr = array();
        foreach($records as $record){ 
            $name = $record->name;
            $email = $record->email;
            $mobile = $record->mobile;
            $city = $record->city;
            $message = $record->message;
            $files = '<a href="uploads/filesdata/'.$record->myfile.'" download><span>'.$record->myfile.'</span></a>';
            $data_arr[] = array( 
                "name" => $name,
                "email" => $email,
                "mobile" => $mobile,
                "city" => $city,
                "message" => $message,
                "files" => $files
            );
        }
        $response = array(
           "draw" => intval($draw),
           "iTotalRecords" => $totalRecords,
           "iTotalDisplayRecords" => $totalRecordswithFilter,
           "aaData" => $data_arr
        );
        return response()->json($response); 
    }  

    public function subscribers(){
        return view('auth.subscribers' );
    }

    public function getSubscribers(Request $request){
        ## Read value
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value
 
        // name records
        $totalRecords = DB::table('subscribers')->select('count(*) as allcount')->count();
        $totalRecordswithFilter = DB::table('subscribers')->select('count(*) as allcount')->where('email', 'like', '%' .$searchValue . '%')->count();

        // Fetch records
        if($columnName=="no"){$columnName="email";}
        $records = DB::table('subscribers')->orderBy($columnName,$columnSortOrder)
               ->where('subscribers.email', 'like', '%' .$searchValue . '%')
              ->select('subscribers.*')
              ->skip($start)
              ->take($rowperpage)
              ->get();

        $data_arr = array();

        foreach($records as $key => $record){ 
            $no = $key+1;
            $email = $record->email; 

           $data_arr[] = array(  
                "no" => $no, 
                "email" => $email, 
           );
        }

        $response = array(
           "draw" => intval($draw),
           "iTotalRecords" => $totalRecords,
           "iTotalDisplayRecords" => $totalRecordswithFilter,
           "aaData" => $data_arr
        );
        return response()->json($response); 
    }  


    public function promember(){
        return view('auth.registerMember' );
    }

    public function getProMember(Request $request){
        ## Read value
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value
 
        // name records
        $totalRecords = ProMemberReg::select('count(*) as allcount')->count();
        $totalRecordswithFilter = ProMemberReg::select('count(*) as allcount')
                            ->orWhere('email', 'like', '%' .$searchValue . '%')
                            ->orWhere('name', 'like', '%' .$searchValue . '%')
                            ->orWhere('profession', 'like', '%' .$searchValue . '%')
                            ->orWhere('mobile', 'like', '%' .$searchValue . '%')
                            ->orWhere('state', 'like', '%' .$searchValue . '%')
                            ->orWhere('city', 'like', '%' .$searchValue . '%')
                            ->orWhere('address', 'like', '%' .$searchValue . '%')
                            ->orWhere('pincode', 'like', '%' .$searchValue . '%')
                            ->orWhere('gender', 'like', '%' .$searchValue . '%')
                            ->orWhere('birthdate', 'like', '%' .$searchValue . '%')
                            ->orWhere('same_address', 'like', '%' .$searchValue . '%')
                            ->count();

        // Fetch records 
        $records = ProMemberReg::orderBy($columnName,$columnSortOrder)
               ->orWhere('email', 'like', '%' .$searchValue . '%')
                ->orWhere('name', 'like', '%' .$searchValue . '%')
                ->orWhere('profession', 'like', '%' .$searchValue . '%')
                ->orWhere('mobile', 'like', '%' .$searchValue . '%')
                ->orWhere('state', 'like', '%' .$searchValue . '%')
                ->orWhere('city', 'like', '%' .$searchValue . '%')
                ->orWhere('address', 'like', '%' .$searchValue . '%')
                ->orWhere('pincode', 'like', '%' .$searchValue . '%')
                ->orWhere('gender', 'like', '%' .$searchValue . '%')
                ->orWhere('birthdate', 'like', '%' .$searchValue . '%')
                ->orWhere('same_address', 'like', '%' .$searchValue . '%')
              ->select('*')
              ->skip($start)
              ->take($rowperpage)
              ->get();

        $data_arr = array();

        foreach($records as $key => $record){ 
            
            $email = $record->email; 
            $name = $record->name; 
            $profession = $record->profession;
            $mobile = $record->mobile;
            $state = $record->state;
            $city = $record->city;
            $address = $record->address;
            $pincode = $record->pincode;
            $gender = $record->gender;
            $birthdate = $record->birthdate;
            $same_address = $record->same_address;

           $data_arr[] = array(   
                "email" => $email, 
                "name" => $name, 
                "profession" => $profession,
                "mobile" => $mobile,
                "state" => $state,
                "city" => $city,
                "address" => $address,
                "pincode" => $pincode,
                "gender" => $gender,
                "birthdate" => $birthdate,
                "same_address" => $same_address,
           );
        }
        $response = array(
           "draw" => intval($draw),
           "iTotalRecords" => $totalRecords,
           "iTotalDisplayRecords" => $totalRecordswithFilter,
           "aaData" => $data_arr
        );
        return response()->json($response); 
    }   
}
