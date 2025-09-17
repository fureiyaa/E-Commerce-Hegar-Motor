@extends('template')
@section('navbar')
<div class="container py-5">
    <h2>CART</h2>
    <hr>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>PRODUK</th>
                    <th>ID MEMBER</th>
                    <th>HARGA</th>
                    <th>JUMLAH</th>
                    <th>TOTAL</th>
                    <th>AKSI</th>

                </tr>
            </thead>
            <tbody>
                @php
                    $total = 0;
                @endphp
                @foreach ( $cart as $item )
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('storage/imgprd/'.$item->product->image)}}" style="width: 100px; height: 100px" class="me-3" alt="Produk">
                            <div class="">
                                <h6 class="mb-0">{{ $item->product->name }}</h6>
                                <small>{{ $item->product->description }}</small>
                            </div>
                            <td>{{ $item->member->id ?? 'N/A' }}</td>
                        </div>
                    </td>
                    <td>{{ $item->product->price }}</td>
                    <td>
                        <input type="number" class="form-control" value="{{ $item->quantity }}" min="1" style="width: 80px">
                    </td>
                    <td>{{ $item->quantity * $item->product->price }}</td>

                    <td>
                        <button class="btn btn-sm btn btn-danger">Hapus</button>
                    </td>
                </tr>
                @php
                    $total = $total + ($item->quantity * $item->product->price)
                @endphp
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="/home" class="btn btn-outline-dark">Lanjut Belanja</a>
        <div>
            <h5> <strong>Total:{{ $total }}</strong></h5>
            <a href="/checkout" class="btn btn-primary">Checkout</a>
        </div>
    </div>
</div>

@endsection
