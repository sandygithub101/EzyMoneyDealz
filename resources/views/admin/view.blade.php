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
                        <th>Name</th>
                        <th>Desc_Short</th>
                        <th>Long_Short</th>
                        <th>Min_Payment</th>
                        <th>Commision_Type</th>
                        <th>Commision_Amount</th>
                        <th>Type_Of_Service</th>
                        <th>Royalty_Amount</th>
                        <th>Royalty_Type</th>
                        <th>Periodcity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- {{ $counter = 1}} -->
                    @foreach ($user as $user)
                    <tr>
                        <td>{{$counter++}}</td>
                        <td>{{$user->name}}</td>
                        <td>{{$user->desc_short}}</td>
                        <td>{!! $user->long_short !!}</td>
                        <td>{{$user->price}}</td>
                        <td>{{$user->commision_type}}</td>
                        <td>{{$user->commision_amount}}</td>
                        <td>{{$user->type_of_service}}</td>
                        <td>{{$user->royalty_amount}}</td>
                        <td>{{$user->royalty_type}}</td>
                        <td>{{$user->period_city}}</td>
                        <td><a class='btn btn-primary' href="edit/{{$user->id}}">Edit</a>
                            <form action="delete/{{$user->id}}" method="post">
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