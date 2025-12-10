<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServiceDocuments;
use DB;
class ServiceDocumentsController extends Controller
{
    public function serviceDocument(){
        $document=Service::Select('id','name')->get();
        return view('admin.serviceDocument',compact('document'));

    }
    public function serviceDocumentInsert(Request $request){
          $data = $request->all();
        for ($i=0; $i < count($data['document_name']); $i++) {  
            $createServiceDocuments = ServiceDocuments::create([
                'document_name' => $data['document_name'][$i],
                'type_of_document' => $data['type_of_document'][$i],
                'description'       => $data['description'][$i],

            ]);
        }

        return redirect("admin/table-ServiceDocuments")->withSuccess('Great! You have Successfully fill the information');
    }

    public function ServiceDocumentstable(){
        // DB::enableQueryLog();
        // $serviceDocuments=ServiceDocuments::join('services', 'services.id', '=', 'service_documents.services')
        // ->where('service_documents.delete_at','=',0)
        // ->get(['service_documents.*','services.name as S_name']);
        // $query = DB::getQueryLog();
        // $query = end($query);
        // dd($serviceDocuments);
        $serviceDocuments=ServiceDocuments::where('delete_at',0)->orderBy('id','asc')->paginate(25);
        return view("admin.serviceDocumenttable", compact('serviceDocuments'))->with('i', (request()->input('page', 1) - 1) * 6);;
    
    
    }
    public function ServiceDocumentsedit(Request $request){
        $serviceDocuments =ServiceDocuments::find($request->id);
        $document=Service::Select('id','name')->get();
    // $document=Service::all();
        return view('admin.serviceDocument',compact('serviceDocuments','document'));
    }
    public function ServiceDocumentsupdate(Request $request){

        $serviceDocuments =ServiceDocuments::where('id', $request->serviceDocuments_id)->update([
            // 'services' => $request->services,
            'type_of_document' => $request->type_of_document,
            'document_name'  => $request->document_name,
            'delete_at'   =>  $request->delete,
            'description'   => $request->description,

        ]); 
        return redirect("/admin/table-ServiceDocuments")->withSuccess('Great! You have Successfully update the information');
    }
    public function ServiceDocumentsdelete($id){
        $serviceDocuments =ServiceDocuments::where('id',$id)->update(["delete_at"=>1]);

        return redirect("admin/table-ServiceDocuments")->with('success','deleted successfully');

    }
}
