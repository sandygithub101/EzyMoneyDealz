<?php

namespace App\Http\Controllers;
use App\Models\ServiceType;
use Illuminate\Http\Request;

class ServiceTypeController extends Controller
{
    public function serviceTypeMaster(){
        return view('admin.admin-master-service-type');
    }
    public function serviceTypeMasterInsert(Request $request){
        $data = $request->all();
        ServiceType::create([
            'name' =>  $data ['name'],
            'description'  => $data['description'],
        ]);
        return view('admin.admin-master-service-type')->with('success','created successfully');
    }
    public function serviceTypeMasterTable(Request $request){
        $serviceType=ServiceType::where('delete_at',0)->orderBy('id','asc')->paginate(25);
        return view("admin.admin-master-service-type-table", compact('serviceType'))->with('i', (request()->input('page', 1) - 1) * 6);
}
public function serviceTypeEdit(Request $request){
    $serviceType=ServiceType::find($request->id);
    return view('admin.admin-master-service-type',compact('serviceType'));
}
public function serviceTypeUpdate(Request $request){

        $serviceType = ServiceType::where('id', $request->service_types_id)->update(['name' => $request->name,
            'description' => $request->description,
]);
return redirect()->route('serviceTypeMasterTable')->with('success','deleted successfully');   
}
public function serviceTypedelete(Request $request){
    $serviceType =ServiceType::where('id','=',$request->id);
    $serviceType->delete();
    return redirect()->route('serviceTypeMasterTable')->with('success','deleted successfully');
}
}
