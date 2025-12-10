<?php

namespace App\Http\Controllers;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ServiceDocuments;
use App\Models\ServiceType;



class ServiceController extends Controller
{
    public function service(){
        return view("admin.service");
    }
    public function CreateSlug($string){
      return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
      }
    public function postService(Request $request){
        $data = $request->all();
        //  dd($data);
      
        $slug=$this->CreateSlug($data['name']);
        Service::create([

                    'name' => $data['name'],
                    'desc_short' => $data['desc_short'],
            
                    'long_short' => $data['long_short'],

                    'price'    => $data['price'],
                    'min_payment'    => $data['min_payment'],
                    'commision_type'    => $data['commision_type'],
                    'commision_amount'  => $data ['commision_amount'],
                    'royalty_amount'    => $data['royalty_amount'],
                    'royalty_type'    => $data['royalty_type'],
                    'type_of_service'  => $data ['type_of_service'],
                    'period_city'  => $data ['period_city'],
                    'service_type'  => $data ['service_type'],
                    'document'  => $data ['document'],

                    // 'payment_required'  =>$data['payment_required'],
                    'slug'  => $slug,

                 ]);
                 return redirect("/admin/table")->withSuccess('Great! You have Successfully fill the information');
    }
    public function table(){
         $user=Service::where('deleted',0)->orderBy('id','asc')->paginate(25);
           return view("admin.view", compact('user'))->with('i', (request()->input('page', 1) - 1) * 6);

    }
     public function edit(Request $request){
        $user =Service::find($request->id);
         
        return view('admin.service',compact('user'));
   }
   public function update(Request $request){
    
    $user =Service::where('id', $request->user_id)->update(['name' => $request->name,
    'desc_short' => $request->desc_short,
    'long_short'  => $request->long_short,
    'price'  =>   $request->price,
    'min_payment'  =>  $request->min_payment,
    'commision_type'  =>  $request->commision_type,
    'commision_amount'  =>  $request->commision_amount,
    'royalty_amount'  =>  $request->royalty_amount,
    'royalty_type'  =>  $request->royalty_type,
    'type_of_service'  =>   $request->type_of_service,
    'period_city'    =>   $request->period_city,
    'service_type'    =>   $request->service_type,
    'document'    =>   $request->document,
    // 'payment_required'  =>$request->payment_required,
    'slug'            => $this->CreateSlug($request->name),

      // 'delete_at'   =>  $request->delete_at,
    
   ]);
   return redirect("/admin/table")->withSuccess('Great! You have Successfully update the information');
   }
   public function delete($id){
    $user =Service::where('id',$id)->update(["deleted"=>1]);

     return redirect("admin/table")->with('success','deleted successfully');

   }
    public function ServicesSlug($slug){
     
      // DB::enableQueryLog();
    $servicesData=Service::Where('slug',$slug)->first();
    // dd(DB::getQueryLog());
    return view('sevicesSlug',compact('servicesData'));
   }
   public function getdocument(Request $request){
    $document=ServiceDocuments::select('id','document_name')->get();
    // dd( $document);
    return Response()->json($document) ;

  }
  public function getServiceType(Request $request){
    $serviceType=ServiceType::get();
    // dd($serviceType);
    return Response()->json($serviceType) ;
  }
  
}