<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
class AdminController extends Controller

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

    public function adminHome()

    {

        return view('admin.admin');

    }
}