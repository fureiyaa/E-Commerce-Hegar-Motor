@extends('admin.templatelogin')
@section('navbarlogin')
<div class="container mt-3">
    <h2>Login Admin</h2>
    <hr>
    @if (session('message'))
    <div class="alert alert-danger">
        {{session('message')}}
    </div>
    @endif

    <form action="/member/authen" method="post">
        @csrf
        <div class="mt-4">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" placeholder="Enter email" name="email">
        </div>
        <div class="mt-4 mb-4">
            <label for="password">Password</label>
            <input type="password" class="form-control" id="password" placeholder="Enter Password" name="password">
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
</div>
@endsection
