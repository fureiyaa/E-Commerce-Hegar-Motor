@extends('admin.templateadmin')
@section('nav')
<div class="container mt-4">
    <h4>Add New Member</h4>
    <hr>
    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Invalid Validate</strong>
        <ul>
            @foreach ($errors->all() as $item)
            <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form action="{{ route('admin.storemember') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-3 mt-3">
            <label for="name" class="form-label"> Name</label>
            <input type="text" name="name" id="name" class="form-control">
        </div>
        <div class="mb-3 mt-3">
            <label for="email" class="form-label"> Email</label>
            <input type="email" name="email" id="email" class="form-control">
        </div>
        <div class="mb-3 mt-3">
            <label for="number" class="form-label"> Number Phone</label>
            <input type="number" name="number" id="number" class="form-control">
        </div>
        <div class="mb-3 mt-3">
            <label for="address" class="form-label"> Address</label>
            <textarea type="text" name="address" rows="5" id="address" class="form-control"></textarea>
        </div>
        <div class="mb-3 mt-3">
            <label for="image" class="form-label"> Image </label>
            <input type="file" name="image" id="image" class="form-control">
        </div>
        <div class="mb-3 mt-3">
            <label for="password" class="form-label">Password</label>
            <input type="text" name="password" id="password" class="form-control">
        </div>
        <div class="mb-3 mt-3">
            <input type="submit" value="SAVE" class="btn btn-primary w-100">
        </div>
    </form>
</div>
@endsection

