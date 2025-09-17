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
    <form action="{{ route('admin.memberupdate', Crypt::encrypt($member->id)) }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-3 mt-3">
            <label for="name" class="form-label"> Name Member</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $member->name }}" required>
        </div>
        <div class="mb-3 mt-3">
            <label for="number" class="form-label"> Number Phone</label>
            <input type="number" name="number" id="number" class="form-control" value="{{ $member->number}}">
        </div>
        <div class="mb-3 mt-3">
            <label for="address" class="form-label"> Address</label>
            <textarea type="text" name="address" rows="5" id="address" class="form-control">{{ $member->address }}</textarea>
        </div>
        <div class="mb-3 mt-3">
            <label for="image" class="form-label"> Image Member</label><br>
            <img src="{{ asset( 'storage/image/'.$member->image )}}" alt="">
            <input type="file" name="image" id="image" class="form-control" >
        </div>
        <div class="mb-3 mt-3">
            <input type="submit" value="SAVE" class="btn btn-primary w-100">
        </div>
    </form>
</div>
@endsection
