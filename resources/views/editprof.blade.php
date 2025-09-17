@extends('template')

@section('navbar')
<div class="container mt-4 mb-2">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="{{ route('memberupdate', Crypt::encrypt($member->id)) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Edit Profil Pengguna</h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <img src="{{ asset('storage/image/'.$member->image) }}"
                                 class="rounded-circle shadow mb-2"
                                 alt="Avatar" style="width: 120px; height: 120px; object-fit: cover;">
                            <input type="file" name="image" class="form-control mt-2">
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $member->name) }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email ?? '') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="number" class="form-label">Nomor HP</label>
                            <input type="text" name="number" id="number" value="{{ old('phone', $member->number) }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea name="address" id="address" class="form-control" rows="3">{{ old('address', $member->address) }}</textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                            <a href="{{ route('profil') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
