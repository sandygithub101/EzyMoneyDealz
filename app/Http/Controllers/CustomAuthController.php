<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use App\Models\SpExpert;
use App\Models\Service;
use Illuminate\Support\Str;
use Mail; 
use DB; 
use App\Models\UserRequestedService;
use Aws\Ses\SesClient;
use Carbon\Carbon; 
use Illuminate\Support\Facades\Auth;
class CustomAuthController extends Controller
{
    public function index()
    {
        if(Auth::check()){
             $service=Service::all();
             return redirect()->route('home')->with( ['service' => $service] ); 
        }
        return view('signin');
    }

    public function indexAdmin()
    {
        return view('admin.signin');
    } 

    public function userIndex(){
        
        $services=Service::all();
        // dd($services);
        return view('index', compact('services'));
        
    }

     public function indexExpert()
    {
        if(Auth::check()){
            $service=Service::all();
            return redirect()->route('expert.dashboard')->with( ['service' => $service] ); 
       }
        return view('expert.signin');
    }  
      
    public function customLogin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
            'type' => 'required',
        ]);
   
        $credentials = $request->only('email', 'password','type');
        if (Auth::attempt($credentials)) {
            return redirect()->intended('user-dashboard')
                        ->withSuccess('Signed in');
        }
  
        return redirect("login")->withSuccess('Login details are not valid');
    }

    public function customAdminLogin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
            'type' => 'required',
        ]);
   
        $credentials = $request->only('email', 'password','type');
        if (Auth::attempt($credentials)) {
            return redirect()->intended('admin/admin-dashboard')
                        ->withSuccess('Signed in');
        }
  
        return redirect("admin/login")->withSuccess('Login details are not valid');
    }

    public function customExpertLogin(Request $request)
    {
        // dd($request);
        $request->validate([
            'email' => 'required',
            'password' => 'required',
            'type' => 'required',
        ]);
   
        $credentials = $request->only('email', 'password','type');
        if (Auth::attempt($credentials)) {
            return redirect()->intended('expert/expert-dashboard')
                        ->withSuccess('Signed in');
        }
  
        return redirect("expert/login")->withSuccess('Login details are not valid');
    }

    public function registration()
    {
        return view('auth.registration');
    }
      
    public function customRegistration(Request $request)
    {  
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);
           
        $data = $request->all();
        $check = $this->create($data);
         
        return redirect("dashboard")->withSuccess('You have signed-in');
    }

    public function create(array $data)
    {
      return User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password'])
      ]);
    }    
    
    public function dashboard()
    {
        if(Auth::check()){
            return view('dashboard');
        }
  
        return redirect("login")->withSuccess('You are not allowed to access');
    }
    
    public function signOut() {
        Session::flush();
        Auth::logout();
  
        return Redirect('login');
    }

    public function signOutAdmin() {
        Session::flush();
        Auth::logout();
  
        return Redirect('admin/login');
    }

    public function signOutExpert() {
        Session::flush();
        Auth::logout();
  
        return Redirect('expert/login');
    }
    public function user(){
        if(Auth::check()){
             $service=Service::all();
             return redirect()->route('home')->with( ['service' => $service] ); 
        }
        return view('userRegistration');
    }

public function userInsert(Request $request){
         $users = $request->all(); 
        User::create([
                    'name' => $users['name'],
                    'email'  => $users ['email'],
                    'phone' =>$users['phone'],
                    'type' =>0,
                    'password' => Hash::make($users['password']),
                    'referral_code' =>$users['referral_code']
                 ]);
                  return redirect()->route('login')->with('success','successfully registered');
        
    }
    public function adminrefferalManage(){

        return view('admin.admin-referral-management');
    }
    public function admin_refferal_get_data(){
        $my_admin_referral_data_sql= User::where('referral_id','!=',NULL)
        // ->where('referral_id','=','users.id')
        ->join('services','services.id','=','users.service')
        ->join('service_types','service_types.id','=','services.service_type')
    ->get([ 'users.name','users.referral_id','users.email','users.created_at','services.name as services','service_types.name as service_type']);
    //  dd($my_admin_referral_data);
    $my_admin_referral_data=array();
        for ($i=0; $i < count($my_admin_referral_data_sql); $i++) {

            $refrelNameData = User::where('id',$my_admin_referral_data_sql[$i]->referral_id)->get();
            if(count($refrelNameData) > 0){
                $refrelName = $refrelNameData[0]->name;
            }else{
                $refrelName = "Self";
            }
        $my_admin_referral_data[]=array(
            "name"=>$my_admin_referral_data_sql[$i]->name,
            "email"=>$my_admin_referral_data_sql[$i]->email,
            "created_at"=>$my_admin_referral_data_sql[$i]->created_at,
            "services"=>$my_admin_referral_data_sql[$i]->services,
            "service_type"=>$my_admin_referral_data_sql[$i]->service_type,
            "referrd_by"=>$refrelName,
        );
        }
        return Response()->json($my_admin_referral_data);
    }
    public function adminrefferal(){
        return view('admin.admin-referral');
    }
    public function admin_referral_service_select(Request $request){
        $users=Service::where('service_type',$request->service_type)->get();
        return Response()->json($users);
        // dd($users);
    
    }
    public function adminInsertReferral(Request $request){ 

        $data = $request->all();
        for ($i=0; $i < count($data['name']); $i++) {  
            $createUser = User::create([
                'name' => $data['name'][$i],
                'email' => $data['email'][$i],
                'phone' => $data['phone'][$i],
                'password' => Hash::make(123456),
                'type'    => 1,
                'service_type'  => $data['service_type'],
                'service'      => $data['service'],
                'referral_id'    => Auth()->user()->id,
            ]);
        }
        return view('admin.admin-referral-management')->with('success','created successfully');
    }
public function forgetPasswordIndex(){
    return view('forgetPassword');
}

public function forgetPasswordInsert(Request $request){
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

public function resetPasswordInsert($token){
    return view('resetPassword', ['token' => $token]);
}
public function resetPasswordIndex(Request $request){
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
public function UserassignJob(){
    return view('userAssignJob');
}

public function userShowAssignJob(){
$jobAssign=UserRequestedService::join('users','users.id','=','user_requested_services.alloted')
->where('users.id',auth()->user()->id)
->join('services','services.id','=','user_requested_services.service_id')
->get(['users.name as expert','user_requested_services.updated_at','services.name','services.service_type','user_requested_services.file_name','user_requested_services.id']);
return Response()->json($jobAssign);
// dd($jobassign);
}
public function user_registration(){
 return view('admin.adminUserRegistrationList');
}
public function user_registration_get_data(){
    $userRegistration=User::where('type','=',0)
    ->where('offered_services','=',NULL)
    ->where('referral_id','=',NULL)
    ->get(['users.created_at','users.name','users.phone','users.email','users.type','users.offered_services']);
    return Response()->json($userRegistration);
    // dd($userRegistration);
}
}