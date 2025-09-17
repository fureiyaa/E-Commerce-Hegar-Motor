@extends('admin.templateadmin')
@section('nav')
<div class="container mt-4">
    <div class="d-md-flex gap-3">
        <div class="card" style="width: 300px; background-color:#010069">
            <div class="card-body d-flex align-items-center justify-content-between text-white">
                <i class="fa-solid fa-gift" style="font-size: 50px"></i>
                <div class="item-count text-end">
                    <h1>{{ $product->count() }}</h1>
                    <h6>Product</h6>
                </div>
            </div>
        </div>

        <div class="card" style="width: 300px; background-color:#010069">
            <div class="card-body d-flex align-items-center justify-content-between text-white">
                <i class="fa-solid fa-gift" style="font-size: 50px"></i>
                <div class="item-count text-end">
                    <h1>{{ $member->count() }}</h1>
                    <h6>Member</h6>
                </div>
            </div>
        </div>

        <div class="card" style="width: 300px; background-color:#010069">
            <div class="card-body d-flex align-items-center justify-content-between text-white">
                <i class="fa-solid fa-gift" style="font-size: 50px"></i>
                <div class="item-count text-end">
                    <h1>{{ $category->count() }}</h1>
                    <h6>Category</h6>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container py-4">
    <div class="row">
        <div class="col-md-6 col-lg-4">
            <div class="card text-white mb-3 shadow-sm rounded-4" style="background-color:#010069">
                <div class="card-body">
                    @php
                        $totalInvoice = 0;
                    @endphp

                    @foreach ($invoices as $invoice)
                    @if ($invoice->status == 1)
                        @php
                            foreach ($invoice->invoicedetail as $item) {
                                $totalInvoice += $item->quantity * $item->price;
                            }
                        @endphp
                    @endif
                    @endforeach
                    <h5 class="card-title">Total Invoice / Wallet</h5>
                    <p class="card-text display-6 fw-bold">Rp {{ number_format($totalInvoice, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
