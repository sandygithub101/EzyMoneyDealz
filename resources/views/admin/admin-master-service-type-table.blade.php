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
<div class="container">
    <div class="row">
        <div class="col-12">
            <table class="table" id="dataTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <!-- <th>Services</th> -->
                        <th>Service Type</th>
                        <th>Description</th>
                        <th>Action</th>
                       
                    </tr>
                </thead>
                <tbody>
                    <!-- {{ $counter = 1}} -->
                    @foreach ($serviceType as $serviceType)
                    <tr>
                        <td>{{$counter++}}</td>
                      
                        <td>{{$serviceType->name}}</td>
                        <td>{{$serviceType->description}}</td>
                        <td><a class='btn btn-primary' href="service-type-edit/{{$serviceType->id}}">Edit</a>
                            <form action="service-type-delete/{{$serviceType->id}}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach

                </tbody>

            </table>
        </div>
    </div>
</div>

@endsection

@section('admin-table-js')

<script>

    $(document).ready(function() {
        $('#dataTable').DataTable( {
            select: true,
            responsive: true
        } );
    } );

</script>

@endsection