@extends('template')
@section('navbar')
<body style="background-color: rgb(248, 248, 248)">
    <div class="container w-100 position-relative mt-5" style="height: 500px;">
      <div class="text-overlay position-absolute bottom-0 start-50 translate-middle text-center text-white bg-opacity-25 p-3 rounded" style="z-index: 10; background-color: #010069;">
        <h2>Selamat Datang di Website HEGAR MOTOR</h2>
        <p>SOLUSI DARI KENDALA MENJADI SEMPURNA</p>
      </div>
      <div id="carouselExample" class="carousel slide h-100" data-bs-ride="carousel">
        <div class="carousel-inner h-100">
          <div class="carousel-item active h-100">
            <img src="{{ asset('images/hegar.png') }}" class="d-block w-100 h-100" alt="Slide 1" style="object-fit: cover;">
          </div>
          <div class="carousel-item h-100">
            <img src="{{ asset('images/hegar2.jpg') }}" class="d-block w-100 h-100" alt="Slide 2" style="object-fit: cover;">
          </div>
          <div class="carousel-item h-100">
            <img src="{{ asset('images/hegar1.jpg') }}" class="d-block w-100 h-100" alt="Slide 3" style="object-fit: cover;">
          </div>
        </div>
      </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
          <span class="visually-hidden">Sebelumnya</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
          <span class="visually-hidden">Berikutnya</span>
        </button>
    </div>
    <div class="container">
        <h3 class="mt-5">New product</h3>
        <div class="d-flex gap-4">
        @foreach ($product as $item )
            {{-- <a href="{{ route('isi', Crypt::encrypt($item->id)) }}"> --}}
                <div class="card mt-5" style="width:300px">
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
</body>
@endsection
