@extends('template')
@section('navbar')
<body style="background-color: rgb(248, 248, 248)" class="mb-12">
    <div class="container w-100 mt-3 mb-10">
        <div class="container justify-content-center">
            <div class="row d-flex justify-content-center">
                    <ul class="nav gap-4 mt-3 d-flex justify-content-center" style="">
                        @foreach ($category as $key => $item)
                            <li class="nav-item d-flex">
                                <a class="{{ $key==0?'active':'' }}" data-bs-toggle="pill" href="#product{{$item->id}}" style="color: black; text-decoration: none;">
                                    <div class="d-flex justify-content-center align-items-center flex-column gap-3">
                                        <img style="border-radius: 100px; width: 100px; height: 100px;" src="{{ asset('storage/category/'.$item->image) }}" alt="">
                                        <h6 style="font-weight: bold">{{$item->name}}</h6>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
            </div>
        </div>
        <hr>
        {{-- @if($product->isEmpty())
            <p>Produk tidak ditemukan.</p>
        @else --}}
        <div class="tab-content mt-4">
            @foreach ($category as $key => $item_category)
                <div class="tab-pane container {{ $key==0 ? 'active':'' }}" id="product{{ $item_category->id }}">
                    <div class="d-flex gap-4">
                        @foreach ($item_category->products as $item )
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
            @endforeach
        </div>
        {{-- @endif --}}
    </div>
</body>
@endsection
