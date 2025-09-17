@extends('admin.templateadmin')
@section('nav')
<div class="container mt-4">
    <h4>Add New Category</h4>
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
    <form action="{{ route('admin.storecat') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-3 mt-3">
            <label for="name" class="form-label"> Category</label>
            <input type="text" name="name" id="name" class="form-control">
        </div>
        <div class="mb-3 mt-3">
            <label for="image" class="form-label"> Image Product</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>
        <div class="mb-3 mt-3">
            <input type="submit" value="SAVE" class="btn btn-primary w-100">
        </div>
    </form>
</div>
@endsection
