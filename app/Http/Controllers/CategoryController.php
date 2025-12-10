<?php

namespace App\Http\Controllers;
use App\Models\category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function addcategory(){
        return view("admin.add-category");
    }
    public function CreateSlug($string){
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
        }
    public function postaddcategory(Request $request){
        $data = $request->all();
        //  dd($data);
        $slug=$this->CreateSlug($data['category_name']);
        category::create([

                    'category_name' => $data['category_name'],
                    'slug'  => $slug,
                    'description' => $data['description'],
            
                    'priority' => $data['priority'],

                    'display_type'    => $data['display_type'],
                    'select_language'    => $data['select_language'],
                    'template_type'    => $data['template_type'],
                    'associate_category'  => $data ['associate_category'],
                    'category_image'  => $data ['category_image'],
                   

                 ]);
                 return redirect("/admin/admin-dashboard")->withSuccess('Great! You have Successfully fill the information');
    }
    public function Categorytable(){
         $category=category::where('delete_at',0)->orderBy('id','asc')->paginate(25);
           return view("admin.table-category", compact('category'))->with('i', (request()->input('page', 1) - 1) * 6);

    }
     public function Categoryedit(Request $request){
        $category =category::find($request->id);
         
        return view('admin.add-category',compact('category'));
   }
   public function Categoryupdate(Request $request){
    
    $category =category::where('id', $request->category_id)->update(['category_name' => $this->CreateSlug($request->category_name),
    'description' => $request->description,
    'priority'  => $request->priority,
    'display_type'  =>   $request->display_type,
    'select_language'  =>  $request->select_language,
    'template_type'  =>  $request->template_type,
    'associate_category'  =>  $request->associate_category,
    'category_image'  =>   $request->category_image,
    'slug'            => $request->slug,
    'delete_at'   =>  $request->delete,
    
   ]);
   return redirect("/admin/table-category")->withSuccess('Great! You have Successfully update the information');
   }
   public function Categorydelete($id){
    $category =category::where('id',$id)->update(["delete"=>1]);

     return redirect("admin/table-category")->with('success','deleted successfully');

   }
    public function CategorySlug($slug){
     
      // DB::enableQueryLog();
    $categoryData=category::Where('slug',$slug)->first();
    // dd(DB::getQueryLog());
    return view('sevicesSlug',compact('servicesData'));
   }
}