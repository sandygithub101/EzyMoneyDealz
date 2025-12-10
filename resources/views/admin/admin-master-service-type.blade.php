@extends('admin.admin-master')
@section('title','Admin | Dashboard')
@extends('admin.admin-navbar')
@extends('admin.admin-sidebar')
@extends('admin.admin-footer')
@section('content')
<div class="container-fluid">
    <div class="row">
        <main class="signup-form my-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-2"></div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-8">
                                <h3 class="text-center">Add Service Type</h3> 
                            </div>
                            </div>
                        </div> 
                        @if(!empty($serviceType))
                        <form class="row" action="{{ route('serviceTypeupdateAdmin') }}" method="POST">
                        <input type="hidden" value="{{$serviceType['id']}}" name="serviceType_id">
                        @else
                        <form action="{{ route ('serviceTypeMasterInsert')}}" method="POST" data-parsley-validate>
                        @endif 
                            @csrf
                            <div class="card" style="width: 50rem; margin:auto;"> 
                                <div class="card-body"> 
                                    <div class="row">
                                        <div class="col-md-4 center">
                                            <div class="form-group mb-3">
                                              <label for="service" class="form-label text-center">Name</label> 
                                              <input type="text" placeholder="Enter Name Here" id="name" class="form-control" name="name" data-parsley-pattern="^[a-zA-Z\s\.\$\&\//\]]+$" data-parsley-trigger="foucsout" data-parsley-trigger="keyup" value="@if(isset($serviceType['name'])){{ $serviceType['name'] }}@endif"
                                              required autofocus>
                                              @if ($errors->has('name'))
                                              <span class="text-danger">{{ $errors->first('name') }}</span>
                                              @endif
                                          </div>
                                          <div class="form-group mb-3">
                                              <label for="description" class="form-label text-center">Description</label> 
                                              <input type="text" placeholder="Enter Description Here" id="description" class="form-control" name="description" value="@if(isset($serviceType['description'])){{ $serviceType['description'] }}@endif"
                                              autofocus>
                                              @if ($errors->has('name'))
                                              <span class="text-danger">{{ $errors->first('name') }}</span>
                                              @endif
                                          </div>
                                      </div>
                                  </div>
                              </div>
                              
                            </div>
                            <div class="mx-auto my-3"> 
                            <button type="submit" style="text-align:center" class="btn btn-dark">Submit</button>
                                </div>
                        </form>
                       
                    </div>
                </div>

              
           
            </div>

        </main>
        <div class="col-md-2"></div>
    </div>
</div>
@endsection