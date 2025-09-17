@extends('admin.templateadmin')
@section('nav')
<div class="container mt-4 bg bg-white">
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between mt-6">
            <h4>MEMBER</h4>
            <a href="{{ route('admin.createmember') }}" class="btn text-white" style="background-color:#010069">NEW MEMBER</a>
        </div>
    </div>
    @if (Session::get('succes') !== null)
    <div class="alert alert-success">
        <strong>Success</strong> {{Session::get('success')}}
    </div>
    @endif
    <hr>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Number</th>
                <th>Address</th>
                <th>Image Member</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($member as $item )
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->number }}</td>
                <td>{{ $item->address }}</td>
                <td><img src="{{ asset('storage/image/'.$item->image) }}" alt="" width="100" height="100"></td>
                <td>
                    <a href="{{ route('admin.deletemem', Crypt::encrypt($item->id)) }}" onclick="return confirm('Hapus data ini?')" class="btn btn-danger">DELETE</a>
                </td>
                <td>
                    <a href="{{ route('admin.editmem', Crypt::encrypt($item->id)) }}" class="btn btn-primary">EDIT</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
