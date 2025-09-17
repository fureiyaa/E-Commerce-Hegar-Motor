@extends('template')
@section('navbar')
<body class="mb-10 d-flex flex-column min-vh-100" style="background-color: rgb(248, 248, 248)">
    <div class="container d-flex justify-content-center mt-3">
        <form action="/pay/{{ Crypt::encrypt($invoice->no_invoice) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card shadow-sm p-4" style="max-width: 500px; width:200%">
                <h5>Confirm your payment</h5>
                <p class="text-muted mb-3">Quickly and secure,free transactions.</p>

                <div class="bg-light p-3 rounded mb-3">
                    <p class="fw-semibold mb-3">Details</p>
                    <div class="d-flex flex-column">
                        <span>Date Invoice {{ date('d-m-Y', strtotime($invoice->created_at)) }}</span>
                        <span>Expired Date Invoice{{ date('d-m-Y', strtotime($invoice->expired_date)) }}</span>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4 fw-semibold">Items</div>
                        <div class="col-md-2 fw-semibold">Qty</div>
                        <div class="col-md-3 fw-semibold">Price</div>
                        <div class="col-md-3 fw-semibold">Subtotal</div>
                    </div>
                    @php
                        $total = 0;
                    @endphp
                    @foreach ($invoice->invoicedetail as $item)
                    <div class="row">
                        <div class="col-md-4">{{$item->product->name }}</div>
                        <div class="col-md-2">{{$item->quantity }}</div>
                        <div class="col-md-3">{{$item->price }}</div>
                        <div class="col-md-3">{{$item->quantity * $item->price }}</div>
                    </div>
                    @php
                        $total = $total + $item->quantity*$item->price;
                    @endphp
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between fw-semibold">
                        <span>Total Amount</span>
                        <span>Rp.{{$total}}</span>
                    </div>
                </div>
                <span class="mb-1">Upload Profil Payment</span>
                <input type="file" name="profil" id="profil" class="form_control">

                <div class="d-flex gap-2 mt-5">
                    <button class="btn btn-primary w-50">Payment</button>
                    <button type="submit" class="btn w-50 text-white" style="background-color: #96000c">Cancel Payment</button>
                </div>
            </div>
        </form>
    </div>
</body>
@endsection
