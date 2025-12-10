<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceDocuments;
use App\Models\UserSelectedService;
use App\Models\User;
use App\Models\Service;
use App\Models\UserRequestedService;
use Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Hash;


class UserSelectedServiceController extends Controller
{
   public function userSelectedService($id){  
    // $user= Auth()->user()->id;
//    dd($id);
    $service=Service::select('id','type_of_service')->where('id',base64_decode($id))->get();
    // dd($data);
    // $service= base64_decode($id);
    // dd($service);
 return view('userServiceSelected',compact('service'));

   }

   public function userSelectedDocument(){
    $serviceDoc=ServiceDocuments::get();
    return Response()->json($serviceDoc);

   }
   public function specialType(Request $request){
    // $this->validate($request, [
    //     'file_name'  => 'required|image|mimes:jpg,jpeg,png|max:2048'
    //    ]);
    // dd($request);
     $userSelect = new UserRequestedService();
        // dd($data);
     $count = count($request->file_name);
    
    $exact=[];//total collection of file 
    for($i = 0; $i < $count; $i++){
        $imageName = time().rand(1,9999).'.'.$request->file_name[$i]->extension();  
        $request->file_name[$i]->move(public_path('file_uploads'), $imageName);
        array_push($exact,$imageName);

    }
    
         $file_name1 = implode(',',$exact);
    //    dd($request);
        $userSelect->service_id = $request->service_id;
        $userSelect->user_id = Auth()->user()->id;
        $userSelect->file_name = $file_name1;
        $userSelect->document_name = $request->document_name;
    // dd($userSelect);
         $userSelect->save();
         return redirect('/user-dashboard')->with('success');
      
    }
    public function get_data_service(Request $request){
        $my_service_details = UserRequestedService::join('users', 'users.id', '=', 'user_requested_services.user_id')
        ->where('users.id','=',auth()->user()->id)
        ->join('services', 'services.id', '=', 'user_requested_services.service_id')
         ->join('service_types', 'service_types.id', '=', 'services.service_type')
        ->get(['user_requested_services.created_at','services.name','users.id', 'service_types.name as sp']);
    // dd(\DB::getQueryLog());
// dd($my_data);
 return Response()->json($my_service_details);

    }
    public function userrefferalManage(){
         return view('user-referral-manage');
        // dd('hey');
    }
    public function user_refferal_get_data(Request $request){
        //    DB::enableQueryLog();
    $my_referral_data= User::where('users.type', '=', 0)
    ->where('users.referral_id','=', auth()->user()->id)
    ->join('services','services.id','=','users.service')
    ->join('service_types','service_types.id','=','users.service_type')
    ->get(['users.name','users.email','users.created_at','services.name as services','service_types.name as service_type','users.referral_id']);
        return Response()->json($my_referral_data);
//    dd(\DB::getQueryLog());
    //  dd($my_referral_data);
    }
    public function user_referral(){
        // dd('hey');
        return view('user-add-referral');
    }
    public function user_referral_service_select(Request $request){
        $users=Service::where('service_type',$request->service_type)->get();
        return Response()->json($users);
        // dd($users);
    
    }
    public function userinsertReferral(Request $request){ 

        $data = $request->all();
        for ($i=0; $i < count($data['name']); $i++) {  
            $createUser = User::create([
                'name' => $data['name'][$i],
                'email' => $data['email'][$i],
                'phone' => $data['phone'][$i],
                'password' => Hash::make(123456),
                'referral_id'    => Auth()->user()->id,
                'type'    => 0,
                'service_type'  => $data['service_type'],
                'service'      => $data['service'],
            ]);
        }
        return view('user-referral-manage')->with('success','created successfully');
    }
   
}
