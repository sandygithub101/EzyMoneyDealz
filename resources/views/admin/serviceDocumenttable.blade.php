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
                        <th>Type Of Document</th>
                        <th>Document Name</th>
                        <th>Description</th>
                        <th>Action</th>
                       
                    </tr>
                </thead>
                <tbody>
                    <!-- {{ $counter = 1}} -->
                    @foreach ($serviceDocuments as $serviceDocuments)
                    <tr>
                        <td>{{$counter++}}</td>
                        <!-- <td>{{$serviceDocuments->S_name}}</td> -->
                        <td>{{$serviceDocuments->type_of_document}}</td>
                        <td>{{$serviceDocuments->document_name}}</td>
                        <td>{{$serviceDocuments->description}}</td>
                        <td><a class='btn btn-primary' href="ServiceDocuments-edit/{{$serviceDocuments->id}}">Edit</a>
                            <form action="ServiceDocuments-delete/{{$serviceDocuments->id}}" method="post">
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