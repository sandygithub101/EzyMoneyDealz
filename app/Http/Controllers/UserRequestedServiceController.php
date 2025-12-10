<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserRequestedService;
use App\Models\ApplyBid;
use App\Models\User;
use App\Models\SpExpert;
use App\Models\ExpertJobStatus;
use App\Models\ServiceDocuments;
use App\Models\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class UserRequestedServiceController extends Controller
{
   public function user_requested_service(Request $request){

     $table = new UserRequestedService();

     $table->user_id = auth()->user()->id;
     $table->service_id = $request->id;
    //  $table->file_name = $file_name1;
    //  $table->document_name = $request->document_name
     $result = $table->save();

     if($result){
        echo 200;
    }else{
        echo 400;
    }

} 

public function get_bit_request(Request $request){

    $data = ApplyBid::join('spExpert', 'spExpert.id', '=', 'apply_bids.user_id')
    ->join('user_requested_services', 'user_requested_services.id', '=', 'apply_bids.bid_id')
    ->join('services', 'services.id', '=', 'user_requested_services.service_id')
    ->get(['spExpert.fname',
        'spExpert.lname',
        'spExpert.id as expert_id',
        'spExpert.email',
        'spExpert.phone_number',
        'spExpert.business_email',
        'apply_bids.amount',
        'services.name',
        'user_requested_services.id',
        'user_requested_services.alloted'
    ]);

    return Response()->json($data);
}

public function bid_status_change(Request $request){

    $data = UserRequestedService::where('id',$request->id)->update(['bid'=>1]);

    if($data){
        echo 200;
    }else{
        echo 400;
    }
    
}

public function get_bid(Request $request){
    
    $data = User::select('offered_services')
    ->where('id',auth()->user()->id)
    ->first();
// dd($data);
    $all_service=explode(',',$data['offered_services']);
    $my_data=[];
    
    $bid_data = UserRequestedService::whereIn('service_id',$all_service)
    ->where('bid',1)
    ->join('users', 'users.id', '=', 'user_requested_services.user_id')
    ->join('services', 'services.id', '=', 'user_requested_services.service_id')
    ->join('service_documents','service_documents.id','=','user_requested_services.document_name')
    ->join('service_types', 'service_types.id', '=', 'services.service_type')
    ->get(['service_documents.document_name as d_name','user_requested_services.bid','user_requested_services.updated_at', 'user_requested_services.id','users.name', 'services.name as S_name','service_types.name as service_type_name']);
    
    if(!empty($bid_data)){
        array_push($my_data, $bid_data);
    }


    // dd($my_data);
    return Response()->json($my_data);
}


public function apply_bid(Request $request){

    $data = ApplyBid::where('user_id',auth()->user()->id)
    ->where('bid_id',$request->bid_id)
    ->first();
    if(!empty($data)){
        echo 403;
        exit;
    }

    $ApplyBid = new ApplyBid();

    $ApplyBid->user_id = auth()->user()->id;
    $ApplyBid->bid_id = $request->bid_id;
    $ApplyBid->amount = $request->amount;
    $result = $ApplyBid->save();
    if($result){
        echo 201;
    }else{
        echo 400;
    }
}

public function get_apply_bid(Request $request){
    $data = ApplyBid::where('user_id',auth()->user()->id)->get();

    // dd($data);
    return Response()->json($data);
}

public function bid_allot(Request $request){

    $data = UserRequestedService::where('id',$request->id)->update(['alloted'=>$request->expert_id]);
    $job=ExpertJobStatus::create(['user_req_id' =>$request->id]);
    if($data){
        echo 200;
    }else{
        echo 400;
    }
}

public function get_request_service(Request $request){
    // DB::enableQueryLog();
 $my_data = UserRequestedService::join('users', 'users.id', '=', 'user_requested_services.user_id')
 ->join('services', 'services.id', '=', 'user_requested_services.service_id')
 ->join('service_documents', 'service_documents.id', '=', 'user_requested_services.document_name')
//  ->join('service_documents','service_documents.id','=','user_requested_services.document_name')
    ->join('service_types', 'service_types.id', '=', 'services.service_type')
 ->get(['user_requested_services.bid','user_requested_services.updated_at', 'user_requested_services.id','user_requested_services.service_id','users.name', 'services.name as S_name', 'services.type_of_service', 'service_types.name as service_type_name','service_documents.document_name as d_name','user_requested_services.alloted']);
//  dd(DB::getQueryLog()); //
//  dd($my_data);
 return Response()->json($my_data);

}
public function get_expert_name(Request $request){
    //   DB::enableQueryLog();
// dd($request);
    $service=User::where('type','=',2)
    ->where('offered_services','LIKE', '%'.$request->id.'%')
    ->get();
    // dd($service);
    // dd(DB::getQueryLog()); 
     return Response()->json($service) ;
 }
 public function get_assign_bit(Request $request){
    //   DB::enableQueryLog();

    $service=User::where('type','=',2)->get();
    // dd($service);
    // dd(DB::getQueryLog()); 
     return Response()->json($service) ;
 }
 public function allot_status_change(Request $request){

    $data = UserRequestedService::where('id',$request->id)->update(['alloted'=>$request]);

    if($data){
        echo 200;
    }else{
        echo 400;
    }
    
}


}
