@extends('template')
@section('navbar')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Profil Pengguna</h4>
                </div>
                <div class="card-body px-4 py-5">
                    <div class="d-flex flex-column align-items-center mb-4">
                        <img src="{{ asset('storage/image/'.$member->image) }}"
                             alt="Foto Profil"
                             class="rounded-circle shadow"
                             style="width: 130px; height: 130px; object-fit: cover;">
                        <h5 class="mt-3">{{ $member->name }}</h5>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="{{ $user->email ?? '' }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input type="text" class="form-control" value="{{ $member->number ?? '-' }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" rows="3" readonly>{{ $member->address ?? '-' }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Tanggal Bergabung</label>
                        <input type="text" class="form-control" value="{{ $member->created_at->format('d M Y') }}" readonly>
                    </div>

                    <div class="text-end">
                        <a href="{{route('editmem',Crypt::encrypt($member->id))}}" class="btn btn-warning px-4">Edit Profil</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
