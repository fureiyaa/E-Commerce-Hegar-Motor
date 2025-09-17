@extends('template')
@section('navbar')
<body style="background-color: rgb(248, 248, 248)" class="d-flex flex-column min-vh-100 mb-12">
    <div class="container w-100 flex-grow-1">
        <div class="container py-5">
            <h2 class="mb-4">Invoices</h2>
        </div>
        <hr>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>No Invoices</th>
                        <th>Image</th>
                        <th>Expired</th>
                        <th>Status Invoice</th>
                        <th>Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice as $item)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$item->no_invoice}}</td>
                        <td>
                            <img src="{{asset('storage/invoice/'.$item->profil)}}" width="100" height="100" alt="">
                        </td>
                        <td>{{ $item->expired_date}}</td>
                        <td>
                            @if ($item->proof == '-')
                                {{'Not Paid'}}
                            @else
                                @if ($item->status == 0)
                                {{'Wait for confirmation'}}
                                @else
                                {{'Paid'}}
                                @endif
                            @endif
                        </td>
                        <td>{{$item->members_id}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
@endsection
