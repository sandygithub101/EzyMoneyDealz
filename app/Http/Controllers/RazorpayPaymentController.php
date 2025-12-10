<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Razorpay\Api\Api;
use App\Models\Service;
use App\Models\User;
use App\Models\UserSelectedService;
use App\Models\UserRequestedService;
use App\Models\Razorpay;
use App\Models\TransactionHistory;
use Session;
use Exception;



class RazorpayPaymentController extends Controller
{
    public function index()
    {        
        return view('razorpayView');
    }

    public function store(Request $request)
    {
        $input = $request->all();
        $userReqService = new UserRequestedService();
    // dd($input);
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        
        $payment = $api->payment->fetch($input['razorpay_payment_id']); 
        // dd($payment);
        $amt = (int)($payment['amount']);
        // dd($amt);
        if(count($input)  && !empty($input['razorpay_payment_id'])) {
            try {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount'=>$amt)); 

                $dataArray          =       array(
                    "transcation_id"=>      $payment['id'],
                    "status"        =>      $payment['status'],
                    "amount"        =>      ($payment['amount']/100),
                    "bank_ref_num"  =>      $payment['bank'],
                    "bankcode"      =>      "",
                    "error"         =>      $payment['error_reason'],
                    "error_Message" =>      $payment['error_description'],
                    "card_id"       =>      $payment['card_id'],
                    "user_id"       =>      auth()->user()->id,
                    "service_id"    =>      $input['service_id'],
                    "date"          =>      date('Y-m-d'),
                    "time"          =>      date('h-i-s a'),
                    "post"          =>      serialize($payment)
                );
                $user           =       TransactionHistory::create($dataArray);


                $userReqService->service_id = $input['service_id'];
                $userReqService->user_id = auth()->user()->id;
                $userReqService->file_name = $input['file_name'];
                $userReqService->document_name = $input['doc_name'];
                $userReqService->save();
                $depositeAmount = $amt/100;
                $user = User::where('id',auth()->user()->id)->first();
                $user->deposit($depositeAmount);

            } catch (Exception $e) {
                return  $e->getMessage();
                Session::put('error',$e->getMessage());
                return redirect()->back();
            }
        }

        Session::put('success', 'Payment successful');
        return redirect()->back();
    }
    public function normalType(Request $request){
        // dd($request);
        $count = count($request->file_name);

    $exact=[];//total collection of file 
    for($i = 0; $i < $count; $i++){
        $imageName = time().rand(1,9999).'.'.$request->file_name[$i]->extension();  
        $request->file_name[$i]->move(public_path('file_uploads'), $imageName);
        array_push($exact,$imageName);

    }
    
    $file_name1 = implode(',',$exact);
    $doc_name = $request->document_name;

    $service_id=UserSelectedService::select();
    $data1=Service::where('id','=',$request->service_id)->first();
    $payment=[
        "total_amount"=>$data1->price,
        "min_payment"=>$data1->min_payment,
    ];

    return view('razorpayshow',compact('payment','data1','file_name1','doc_name'));
}

public function normalType1(Request $request){
    
    $file_name1 = $request->file_name;
    $doc_name = $request->doc_name;

    $razorpay = new Razorpay();
    $data1=Service::where('id','=',$request->service_id)->first();
    $remain_amount = $data1->price - $request->custom_pay;
    $payment=[
        "total_amount"=>$data1->price,
        "min_payment"=>$data1->min_payment,
        "remain_amount"=>$remain_amount,
        "custom_pay"=> $request->custom_pay,
    ];

    return view('razorpayView',compact('payment','data1','file_name1','doc_name'));
}                                                                                                                                                                

    // public function showview(Request $request){
    //     // $type='%';
    //     // $minPay="min_payment"/100*;
    //     $service_id=UserSelectedService::select();
    //     $data=Service::where('id','=',$request->service_id)->first();
    //     //  dd($data);
    //     // if($data->commision_type=="cash"){
    //     //     $min_payment=$data->min_payment;
    //     // }else{
    //     //     $min_payment=$data->commision_amount;
    //     // }

    //     $payment=[
    //         "total_amount"=>$data->price,
    //         "min_payment"=>$data->min_payment,
    //     ];
    //     // dd($payment);
    //     return view('razorpayshow',compact('payment'));
    // }
}