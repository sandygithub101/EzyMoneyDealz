@extends('user-master')
@extends('user-navbar')
@extends('user-footer')
@section('title','User Login')
@section('content')
@if($message = Session::get('success'))
<div class="alert alert-info">
    {{$message}}
</div>
@endif



    <div class="container mt-5 mb-5">

        <div class="row">

            <div class="col-md-10 offset-md-2">

                <div class="card">

                    <div class="card-header">User Service Selected Document</div>
                    <div class="row">
                            <div class="col-md-8">
                            
                            </div>
                            <div class="col-md-4 " style="text-align: end;">
                            <button class="btn btn-sm btn-primary addField1 pull-right">Add  <span style="font-size:16px; font-weight:bold;"> +</span>
                            </button> 
                            </div>
                        </div> 


                    <div class="card-body">
                      
                        <form class="row" action="{{ route(($service[0]->type_of_service == 'normal')? 'normalType' : 'specialType')}}" method="POST" id="specialType"  enctype="multipart/form-data" data-parsley-validate >
                   
                         
                            @csrf
                            <div class="col-md-3 ">
                                <div class="form-group mb-3"> 
                                    <label for="DocumentList" class="form-label">Document List</label> 
                                    <div class="d-flex align-items-center">
                                       
                                             <select class="form-select flexCheckDefault5" name="document_name" id="flexCheckDefault5" aria-label="Default select example" required>
                                               
                                            </select>
                                    </div>
                                    @if ($errors->has('Document_list'))

                                    <span class="text-danger">{{ $errors->first('Document_list') }}</span>

                                    @endif 
                                </div> 
                                <label for="filename" class="form-label">File:</label>
                                        <input type="file" name="file_name[]" value="" multiple="multiple" id="upload" accept="image/jpeg"required>
                                       
                                    @if ($errors->has('filename'))

                                        <span class="text-danger">{{ $errors->first('filename') }}</span>

                                    @endif
                                    
                                </div>
                          
                            </div>
                            <input type="hidden" value="{{$service[0]->id}}" name="service_id">
                            <input type="hidden" name="type_of_service" value="{{$service[0]->type_of_service}}">
                        <div class="formBoxArea">
                            <hr>
                        </div>
                         <div class="col-md-6 offset-md-4">

                       
                             <button  type="submit" name="submit"   class="btn btn-primary" id="btn-submit" style="margin-left:100px">
                                    SUBMIT
                         
                            </button> 
                            
                              
                                   

                        </div>
    
                           
                        </form>
                           
                    </form>



                    </div>

                </div>

            </div>

        </div>

    </div>
    @section('userserviceselectedJsFile')
<script type="text/javascript">

$.ajaxSetup({

headers: {

    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

}

});
var add_button      = $(".addField1");
    var max_fields      = 10;
    var inputs = 1;
    $(document).ready(function () {  
        getServiceSelect();
    });
    function getServiceSelect(){
    $.ajax({
        url: "{{URL::to('/userSelectDocument')}}",
        type: "POST",
        success:function(dem){
            console.log(dem);
           var select= '<option value="">Please Select User Service Document</option>';
            for(i=0;i<dem.length;i++){
                select+='<option value="' + dem[i].id + '">' + dem[i].document_name + '</option>';  
            }
                 $('.flexCheckDefault5').html(select);
        }
    });
    }
    $(document).on("click",".addField1", function(e){ 
        e.preventDefault();
        var add;
        add = $('<div class="row subAddConn"><div class="col-md-3"> <div class="form-group mb-3"> <label for="DocumentList" class="form-label">Document List</label><div class="d-flex align-items-center"> <select class="form-select flexCheckDefault5" name="document_name[]" id="flexCheckDefault5" aria-label="Default select example"></select></div><input type="file" name="" value=""></div></div></div><a class="btn btn-sm float-right btn-danger deleteEdu" href="javascript:;"><i class="fas fa-times-circle"></i></a></div><div class="col-md-12"><hr></div><div class="clearfix"></div>');
        if(inputs < max_fields){
         inputs++;
         $(".formBoxArea").append(add); //add input box
         getServiceSelect();
     }
     else
     {
         alert('You Reached the limits')
     }
 });
 $(document).on("click",".deleteEdu", function(e){
    // console.log(e);
    e.preventDefault();$(this).closest(".subEdu1").remove(); /*$(this).parent('div').remove(); */inputs--;
  });

//   $(document).ready(function() {   //button change//
// if('{{$service[0]->type_of_service}}'=='normal'){
//     $("#btn-submit").css("display","none");
// }
// else{
//      $("#btn-send").css("display","none");
// }
// });



//    $(document).ready(function() {
//     $('#upload').parsley();
//          window.Parsley.addValidator('uppercase', {
//   requirementType: 'number',
//   validateString: function(value, requirement) {
//     var uppercases = value.match(/[A-Z]/g) || [];
//     return uppercases.length >= requirement;
//   },
//   messages: {
//     en: 'Your password must contain at least (%s) uppercase letter.'
//   }
// });
//    });
</script>
@stop
@endsection