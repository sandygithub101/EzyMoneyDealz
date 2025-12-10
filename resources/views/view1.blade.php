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
<table id="dataTable" border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone number</th>
            <th>Business name</th>
            <th>Business email</th>
            <th>Business_phone_number</th>
            <th>sp_type</th>
            <th>servicable_pincode</th>
            <th>full_address</th>
            <th>service_different</th>
            <th>referal_services</th>

            <th width=480px>Action</th>
        </tr>
    </thead>
    <tbody>
        {{ $counter =1}}
        @foreach ($users as $users)
        <tr>


            <td>{{$counter++}}</td>
            <td>{{$users->name}}</td>
            <td>{{$users->email}}</td>
            <td>{{$users->phone_number}}</td>
            <td>{{$users->business_name}}</td>
            <td>{{$users->business_email}}</td>
            <td>{{$users->business_phone_number}}</td>
            <td>{{$users->sp_type}}</td>
            <td>{{$users->servicable_pincode}}</td>
            <td>{{$users->full_address}}</td>
            <td>{{$users->service_different}}</td>
            <td>{{$users->referal_services}}</td>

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