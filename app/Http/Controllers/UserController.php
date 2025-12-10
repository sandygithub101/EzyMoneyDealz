<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; 
use App\Models\User;
use App\Models\SpExpert;
use App\Models\Service;
use Hash;
use Session;
class UserController extends Controller

{
    /**

     * Create a new controller instance.

     *

     * @return void

     */

    public function __construct()

    {

        $this->middleware('auth');

    }
    /**

     * Show the application dashboard.

     *

     * @return \Illuminate\Contracts\Support\Renderable

     */
    public function index()

    {
        $service=Service::where('deleted',0)->orderBy('id','asc')->paginate(25);
        $user = User::where('id', auth()->user()->id)->first();
        $bal = $user->balance;
        return view("user-dashboard", compact('service','bal'))->with('i', (request()->input('page', 1) - 1) * 6);

        // return view('user-dashboard');

    } 

    public function userDetails(Request $request)
    {
        $users = User::where('id', $request->userId)->get();
        return response()->json($users); 
    } 

    

}