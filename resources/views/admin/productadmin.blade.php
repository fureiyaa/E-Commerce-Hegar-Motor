@extends('admin.templateadmin')
@section('nav')
 <div class="container mt-4 bg bg-white">
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between mt-6">
            <h4>DATA PRODUK</h4>
            <a href="{{ route('admin.createpro') }}" class="btn text-white" style="background-color:#010069">NEW PRODUK</a>
        </div>
    </div>
    <hr>
    <table class="table table-striped table-hover table-bordered shadow">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Name Product</th>
                <th>Price</th>
                <th>Description</th>
                <th>Category Name</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($product as $item )
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->price }}</td>
                <td>{{ $item->description }}</td>
                <td>{{ $item->category->name }}</td>
                <td><img src="{{ asset('storage/imgprd/'.$item->image) }}" alt="" width="100" height="100"></td>
                <td>
                    <a href="{{ route('deletepro', Crypt::encrypt($item->id)) }}" onclick="return confirm('Hapus data ini?')" class="btn btn-danger">DELETE</a>
                    <a href="{{ route('admin.editpro', Crypt::encrypt($item->id)) }}" class="btn btn-primary">EDIT</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
 </div>
@endsection
