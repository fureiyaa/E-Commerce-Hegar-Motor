@extends('template')
@section('navbar')
<div class="container w-100 mt-3 mb-10">
    <div class="tab-content mt-4">
        <div class="d-flex gap-4">
            @foreach ($product as $item )
                {{-- <a href="{{ route('isi', Crypt::encrypt($item->id)) }}"> --}}
                    <div class="card mt-5" style="width: 300px">
                        <img class="card-img-top" src="{{ asset('storage/imgprd/'.$item->image)}}" alt="Card image">
                        <div class="card-body h-100">
                            <h4 class="card-title">{{ $item ->name}}</h4>
                            <p class="card-text mb-3">{{ $item->description}}</p>
                            <div class="d-flex justify-content-center gap-4 flex-column">
                                <label for="" style="color: #010069; font-weight: bold; font-size: 20px;" class=" p-1 rounded h-100">Rp.{{number_format($item->price,2,",",".") }}</label>
                                <a href="/cart/{{ Crypt::encrypt($item->id) }}" class="btn text-white" style="background-color:#010069">Masukan Ke Keranjang</a>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
