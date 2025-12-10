@extends('admin.admin-master')
@section('title','Admin | Dashboard')
@extends('admin.admin-navbar')
@extends('admin.admin-sidebar')
@extends('admin.admin-footer')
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

                    <div class="card-header">Service document</div>
                    <div class="row">
                            <div class="col-md-8">
                            
                            </div>
                            <div class="col-md-4 " style="text-align: end;">
                            <button class="btn btn-sm btn-primary addField pull-right">Add  <span style="font-size:16px; font-weight:bold;">+ </span></button> 
                            </div>
                        </div> 

                    <div class="card-body">
                  
                    @if(!empty($serviceDocuments))
                    <form class="row" action="{{ route('ServiceDocumentsupdate') }}" method="POST">
                    <input type="hidden" value="{{$serviceDocuments['id']}}" name="serviceDocuments_id">
                        @else
                        <form class="row" action="{{ route('serviceDocumentInsert') }}" method="POST" data-parsley-validate="">
                    @endif 
               
                            @csrf
                            <!-- <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="service">Service</label>
                                    <select name="services" aria-label="Default select example" id="flexCheckDefault4" class="form-control">
                                            <option value="none" selected disabled hidden>Please Select Services</option>
                                            @foreach ($document as $documents)
                                        
                                        <option value="{{ $documents->id }}">{{ $documents->name }}</option>
                                         @endforeach
                                        
                                        </select>
                                    @if ($errors->has('services'))

                                        <span class="text-danger">{{ $errors->first('services') }}</span>

                                    @endif
                                </div>
                            </div> -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleDocumentName">Document Name</label>
                                    <input type="text" id="document_name"  class="form-control" name="document_name[]" value="@if(isset($serviceDocuments['document_name'])){{ $serviceDocuments['document_name'] }}@endif"  required=""   placeholder="Document Name">

                                    @if ($errors->has('document_name'))

                                        <span class="text-danger">{{ $errors->first('document_name') }}</span>

                                    @endif
                                </div>
                                </div>
                          
                                     <div class="col-12 col-md-6">
                                         <div class="form-group">
                                            <label for="exampleTypeOfDocument">Type Of Document</label>
                                             <input type="text" id="type_of_document"  class="form-control" name="type_of_document[]"  value="@if(isset($serviceDocuments['type_of_document'])){{ $serviceDocuments['type_of_document'] }}@endif"  required="" placeholder="Type Of Document">

                                            @if ($errors->has('type_of_document'))

                                                 <span class="text-danger">{{ $errors->first('type_of_document') }}</span>

                                             @endif
                                         </div>
                                     </div>
                                     <div class="col-12 col-md-6">
                                         <div class="form-group">
                                            <label for="exampledescription">Description</label>
                                             <input type="text" id="description"  class="form-control" name="description[]"  value="@if(isset($serviceDocuments['description'])){{ $serviceDocuments['description'] }}@endif"  required="" placeholder="Type Of Document">

                                            @if ($errors->has('description'))

                                                 <span class="text-danger">{{ $errors->first('description') }}</span>

                                             @endif
                                         </div>
                                     </div>


                            <input type="hidden" name="" value="">
                        <div class="formBoxArea">
                            <hr>
                        </div>
                            

                            <div class="col-md-6 offset-md-4">

                                <button type="submit" class="btn btn-primary" style="margin-left:100px">

                                    Submit

                                </button>

                            </div>

                        </form>



                    </div>

                </div>

            </div>

        </div>

    </div>
    @section('servicedocumentJsFile')
<script type="text/javascript">
     var add_button1      = $(".addField");
    var max_fields      = 10;
    var inputs = 1;

    $(document).on("click",".addField", function(e){ 
        e.preventDefault();
        console.log(e);
        var add;
        add = $('<div class="row subAddConn"><div class="col-md-4"><class="form-group"><label for="exampleDocumentName">Document Name</label><input type="text" id="document_name" class="form-control" name="document_name[]" value="" placeholder="Document Name"></div><div class="col-12 col-md-6"><div class="form-group"><label for="exampleTypeOfDocument">Type Of Document</label><input type="text" id="type_of_document"  class="form-control" name="type_of_document[]"  value="" placeholder="Type Of Document"</div></div></div></div> <div class="col-12 col-md-6"> <div class="form-group"><label for="exampledescription">Description</label><input type="text" id="description"  class="form-control" name="description[]" placeholder="Description">  </div><div class="col-md-12"><a class="btn btn-sm float-right btn-danger deleteEdut" href="javascript:;"><i class="fas fa-times-circle"></i></a></div><div class="col-md-12"><hr></div></div><div class="clearfix"></div>');
        if(inputs < max_fields){
         inputs++;
         $(".formBoxArea").append(add);
        }
         else{
            alert('You Reached the limits')
         }
        });
        $(document).on("click",".deleteEdut", function(e){
            // console.log(hii);
        e.preventDefault();$(this).closest(".subAddConn").remove(); /*$(this).parent('div').remove(); */inputs--;
    });
</script>
@stop
@endsection