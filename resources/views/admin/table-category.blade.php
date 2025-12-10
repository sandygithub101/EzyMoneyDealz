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
                        <th>Category Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Priority</th>
                        <th>Display Type</th>
                        <th>Select Language</th>
                        <th>Template Type</th>
                        <th>Associate Category</th>
                        <th>Category Image</th>
                

                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- {{ $counter = 1}} -->
                    @foreach ($category as $category)
                    <tr>
                        <td>{{$counter++}}</td>
                        <td>{{$category->category_name}}</td>
                        <td>{{$category->slug}}</td>
                        <td>{{$category->description}}</td>
                        <td>{{$category->priority}}</td>
                        <td>{{$category->display_type}}</td>
                        <td>{{$category->select_language}}</td>
                        <td>{{$category->template_type}}</td>
                        <td>{{$category->associate_category}}</td>
                        <td>{{$category->category_image}}</td>

                        <td><a class='btn btn-primary' href="category-edit/{{$category->id}}">Edit</a>
                            <form action="category-delete/{{$category->id}}" method="post">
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