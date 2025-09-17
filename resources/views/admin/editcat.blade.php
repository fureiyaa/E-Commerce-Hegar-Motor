@extends('admin.templateadmin')
@section('nav')
<div class="container mt-4">
    <h4>Add New Product</h4>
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
    <form action="{{ route('admin.updatecat', Crypt::encrypt($category->id)) }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-3 mt-3">
            <label for="name" class="form-label"> Name Product</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $category->name }}">
        </div>
        <div class="mb-3 mt-3">
            <label for="image" class="form-label"> Image Product</label>
            <input type="file" name="image" id="image" class="form-control" value="{{ $category->image }}">
        </div>
        <div class="mb-3 mt-3">
            <input type="submit" value="SAVE" class="btn btn-primary w-100">
        </div>
    </form>
</div>
@endsection
