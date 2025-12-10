<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\SpExpert;
use App\Models\User;
use App\Models\Service;
use App\Models\UserRequestedService;
use Illuminate\Support\Facades\Auth;
use Hash;
use Mail; 
use Carbon\Carbon; 
use App\Models\ExpertJobStatus;
use Aws\Ses\SesClient;


class SpExpertController extends Controller
{
    public function spExpert(){
        if(Auth::check()){
            $service=Service::all();
            return redirect()->route('expert.login')->with( ['service' => $service] ); 
       }
      $service=Service::Select('id','name')->get();
    // dd($service);

        return view('expert.spExpert',compact('service'));

    }

    public function spExpertpost(Request $request){
        // dd($request->support_doc[0]->extension());
        $data = $request->all();

         $count = count($request->support_doc);
        //  dd($count);
         $exact=[];//total collection of file 
        for($i = 0; $i < $count; $i++){

            // $imageName = time().rand(1,9999).'.'.$request->support_doc[$i]->extension();  
            // $request->support_doc[$i]->move(public_path('file_uploads'), $imageName);

            $imageName = time().rand(1,9999).'.'.$request->support_doc[$i]->extension();  
            $request->support_doc[$i]->move(public_path('file_uploads'), $imageName);

// dd($request->support_doc[$i]->extension());
            array_push($exact,$imageName);
            // $support_doc = $imageName;
            // $type = $request->type[0];
            // $created_by = auth()->user()->id;
            // $data=array('support_doc'=> $support_doc,'type'=> $type,'created_by'=> $created_by);
            // $result=SpExpert::create($data);
           
        }
        // dd($exact);
         $support_doc = implode(',',$exact);
        //  dd($support_doc);
        //  dd($data['referal_services']);
        if(isset($request->type) && $request->type=='admin'){

            $offered_services = $request->offered_services;
            $referal_services = $request->referal_services;

        }else{

            $offered_services = implode(',',$data ['offered_services']);
            $referal_services = implode(',',$data['referal_services']);
        }

        $createExpert = User::create([
           'name' => $data['fname'].','.$data['lname'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make(123456),
            'business_name'    => $data['business_name'],
            'business_email'    => $data['business_email'],
            'business_phone_number'    => $data['business_phone_number'],
            'service_type'  => $data ['service_type'],
             'support_doc'  =>$support_doc,
            'servicable_pincode'  => $data ['servicable_pincode'],
            'full_address'  => $data ['full_address'],
            'country'  => $data ['country'],
            'state'  => $data ['state'],
            'city'  => $data ['city'],
            'offered_services'  => $offered_services,
            'referal_services'   => $referal_services,
            'type' => 2,
          

        ]);
        // dd($suport);
        $spExpertId = $createExpert->id;
                 // return redirect()->route('login')->with('success','successfully registered');
        if(isset($request->type) && $request->type=='admin'){
            echo 200;
        }else{

            return view('expert.add-referral', compact('spExpertId'));
        }
        // $count = count($request->support_doc);
        // for($i = 0; $i < $count; $i++){

        //     $imageName = time().rand(1,9999).'.'.$request->image[$i]->extension();  
        //     $request->image[$i]->move(public_path('file_upload'), $imageName);

        //     $support_doc = $imageName;
        //     $type = $request->type[0];
        //     $created_by = auth()->user()->id;
        //     $data=array('support_doc'=> $support_doc,'type'=> $type,'created_by'=> $created_by);
        //     $result=SpExpert::create($data);
        // }
        
    }


    public function insertReferral(Request $request){ 

        $data = $request->all();
        for ($i=0; $i < count($data['name']); $i++) {  
            $createUser = User::create([
                'name' => $data['name'][$i],
                'email' => $data['email'][$i],
                'phone' => $data['phone'][$i],
                'password' => Hash::make(123456),
                'referral_id'    => $data['sp_expert_id'],
                'type'    => 3,
                'service_type'  => $data['service_type'],
                'service'      => $data['service'],
            ]);
        }
        return view('expert.signin')->with('success','created successfully');
    }
    public function addRef(Request $request){ 

        $data = $request->all();
        for ($i=0; $i < count($data['name']); $i++) {  
            $createUser = User::create([
                'name' => $data['name'][$i],
                'email' => $data['email'][$i],
                'phone' => $data['phone'][$i],
                'password' => Hash::make(123456),
                'referral_id'    => $data['sp_expert_id'],
                'type'    => 3,
                'service_type'  => $data['service_type'],
                'service'      => $data['service'],
            ]);
        }
        return view('expert.refferal-manage')->with('success','created successfully');
    }


    public function tables(){
       $users= User::orderBy('id','asc')->paginate(6)
      ->where('tbl_states.id','=','tbl_cities.state_id')
    ->join('tbl_cities', 'tbl_states.id', '=', 'tbl_cities.state_id')
    ->get(['tbl_states.name AS s_name','tbl_cities.name AS c_name']);
       return view('view1', compact('users'))->with('i', (request()->input('page', 1) - 1) * 6);

   }
   public function edits(Request $request){
    $users=SpExpert::find($request->id);
    return view('spExpert',compact('users'));
}
public function updates(Request $request){
    $users = User::where('id', $request->users_id)->update(['fname' => $request->fname,
        'lname' => $request->lname,
        'email' => $request->email,
        'phone_number'  => $request->phone_number,
        'business_name'  =>   $request->business_name,
        'business_email'  =>  $request->business_email,
        'business_phone_number'  =>  $request->business_phone_number,
        'service_type'  =>  $request->service_type,
        'support_doc'  =>   $request->support_doc,
        'servicable_pincode'  =>   $request->servicable_pincode,
        'full_address'  =>   $request->full_address,
        'country'       => $request->country,
        'state'       => $request->state,
        'city'       => $request->city,
        'service_different'  =>   $request->service_different,
        'referal_services'  =>   $request->referal_services,
    ]);
    return redirect()->route('view1')->with('success','updated successfully');
}
public function delete1(Request $request){
    $users =User::where('id','=',$request->id);
    $users->delete();
    return redirect()->route('view1')->with('success','deleted successfully');
}

public function get_expert_list(){
    $users=User::Where('deleted',0)
    ->join('tbl_states','tbl_states.id','=','users.state')
    ->join('tbl_cities', 'tbl_cities.id', '=', 'users.city')
    ->get(['tbl_states.name AS s_name','tbl_cities.name AS c_name','users.offered_services as offered','users.*']);

    return Response()->json($users);

}

public function get_for_update(Request $request){
  
    $users=User::Where('id',$request->id)->first();
//    $my_array = explode(',',$users->offered_services);
//     $service_name=Service::WhereIn('id',$my_array)->get('name as S_name');
    // dd($service_name);
    $service_name=Service::get();
    $my_data=[$users,$service_name];

    return Response()->json($my_data);

}

public function expert_update(Request $request){
    $users=User::Where('id',$request->id)->update(["fname"=>$request->fname,"lname"=>$request->lname,"email"=>$request->email,"phone_number"=>$request->p_number,"business_name"=>$request->b_name,"business_email"=>$request->b_email,"business_phone_number"=>$request->b_number,"sp_type"=>$request->sp_type,"full_address"=>$request->f_address,"servicable_pincode"=>$request->s_pincode]);

    if($users){

        echo 200;

    }else{
        
        echo 400;
    }

}

public function delete_expert(Request $request){
    $users=User::Where('id',$request->id)->update(['deleted'=>1]);

    if($users){
        echo 200;
    }else{
        echo 400;
    }

}
public function service_select(Request $request){
    $users=Service::where('service_type',$request->service_type)->get();
    return Response()->json($users);
    dd($users);

}
public function country(){

    $country = DB::table('countries')->get();
return Response()->json($country);
}
    public function state(Request $request){

        $state = DB::table('states')->where("country_id",$request->country)->get();
        // dd($state);
    return Response()->json($state);
    
    }
    public function city(Request $request){

         $city = DB::table('cities')->where("state_id",$request->state)->get(); 
        //   dd($request->id);
     
        // dd($city[0]->name);
     return Response()->json($city);
    }
    public function joinkey(Request $request){
    $stateCities = DB::table('states')->where('states.id','=','cities.state_id')
    ->join('cities', 'states.id', '=', 'cities.state_id')
   
    ->get(['states.name', 'cities.name']);
     return Response()->json($stateCities);
  
    }
    // public function joinkey1(Request $request){
    //     $countryState = DB::table('countries')->where('countries.id','=','states.country_id')
    //     ->join('states', 'countries.id', '=', 'states.country_id')
       
    //     ->get(['countries.name', 'states.name']);
    //      return Response()->json($countryState);
      
    //     }
    public function refferalManage(){
        return view('expert.refferal-manage');
    }
    public function refferal_get_data(){
        // DB::enableQueryLog();
    $my_referral_data=User::where('users.type', '=', 3)
    ->where('users.referral_id','=', auth()->user()->id)
    ->join('services','services.id','=','users.service')
    ->join('service_types','service_types.id','=','users.service_type')
    ->get(['users.name','users.email','users.created_at','services.name as services','service_types.name as service_type','users.referral_id']);
    // dd($my_referral_data);
        return Response()->json($my_referral_data);
    // dd(\DB::getQueryLog());
   
    }
    public function addExpert(Request $request){
        $service = Service::where('service_type',$request->service_type)->get();
//  dd($service);
  
 return Response()->json($service);
  
      }
      public function expertforgetPasswordIndex(){
        return view('expert.expertforgetpassword');
    }
    public function expertforgetPasswordInsert(Request $request){
        $data = $request->all();
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email not found']);
        }
    
        $token = app('auth.password.broker')->createToken($user);
        Mail::to($user->email)->send(new password_resets($user, $token));
        $message->subject('Reset Password');
    
        return redirect()->with('message', 'We have emailed your password reset link!');
    
    }
    
    public function expertresetPasswordIndex($token){
        return view('resetPassword', ['token' => $token]);
    }
    public function expertresetPasswordInsert(Request $request){
    $request->validate([
    
        'email' => 'required|email|exists:users',
    
        'password' => 'required|string|min:6|confirmed',
    
        'password_confirmation' => 'required'
    
    ]);
    $updatePassword = DB::table('password_resets')
    
                        ->where([
                          'email' => $request->email, 
    
                          'token' => $request->token
    
                        ])
                        ->first();
    if(!$updatePassword){
    
        return back()->withInput()->with('error', 'Invalid token!');
    }
    $user = User::where('email', $request->email)
    
                ->update(['password' => Hash::make($request->password)]);
    DB::table('password_resets')->where(['email'=> $request->email])->delete();
    return redirect('/login')->with('message', 'Your password has been changed!');
    
    }
    public function ExpertassignJob(){
        return view('expert.assignJob');
    }

  public function assignJob(){
    $jobassign=UserRequestedService::join('users','users.id','=','user_requested_services.alloted')
    ->where('users.id',auth()->user()->id)
    ->join('services','services.id','=','user_requested_services.service_id')
    ->join('service_documents','service_documents.id','=','user_requested_services.document_name')
    ->join('service_types', 'service_types.id', '=', 'services.service_type')
    ->get(['users.name as expert','user_requested_services.updated_at','services.name','user_requested_services.file_name','users.id','user_requested_services.id as req','service_types.name as service_type_name']);
    return Response()->json($jobassign);
    // dd($jobassign);
  }

  public function changeExpertStatus(Request $request){   
    $job=ExpertJobStatus::create(['user_req_id' =>$request->req_id,'status' =>$request->statusVal]);
    if($job){
        echo 200;
    }else{
        echo 400;
    }
  }
  public function selectchangeExpertStatus(Request $request){   
    $statusjob=ExpertJobStatus::select('user_req_id','status')->get();
    return Response()->json($statusjob);
  }
}