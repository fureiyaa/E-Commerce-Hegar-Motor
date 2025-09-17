@extends('admin.templateadmin')
@section('nav')
<div class="container mt-4">
    <h4>Edit Product</h4>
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
    <form action="{{ route('admin.updatepro', Crypt::encrypt($product->id)) }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-3 mt-3">
            <label for="name" class="form-label"> Name Product</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $product->name }}" required>
        </div>
        <div class="mb-3 mt-3">
            <label for="price" class="form-label"> Price</label>
            <input type="price" name="price" id="price" class="form-control" value="{{ $product->price}}">
        </div>
        <div class="mb-3 mt-3">
            <label for="description" class="form-label"> Description</label>
            <textarea type="text" name="description" rows="5" id="description" class="form-control">{{ $product->description }}</textarea>
        </div>
        <div class="mb-3 mt-3">
            <label for="image" class="form-label"> Image Product</label><br>
            <img src="{{ asset( 'storage/imgprd/'.$product->image )}}" alt="">
            <input type="file" name="image" id="image" class="form-control" >
        </div>
                <div class="mb-3 mt-3">
            <label for="categories_id" class="form-label"> Category Product</label>
            <select name="categories_id" id="categories_id" class="form-select">
                @foreach ($category as $item)
                <option value="{{ $item->id }}"{{ $product->categories_id == $item->id ? 'selected' : '' }}>{{$item->name}}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3 mt-3">
            <input type="submit" value="SAVE" class="btn btn-primary w-100">
        </div>
    </form>
</div>
@endsection
