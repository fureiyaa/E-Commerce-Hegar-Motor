@extends('admin.templateadmin')
@section('nav')
<div class="container w-100 mt-4">
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between mt-6">
            <h4>INVOICE</h4>
        </div>
    </div>
    <hr>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>No Invoices</th>
                    <th>Bukti</th>
                    <th>Expired</th>
                    <th>Status Invoice</th>
                    <th>Member Id</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice as $item)
                <form action="/admin/status/{{ Crypt::encrypt($item->no_invoice)}}" method="POST">
                    @csrf
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$item->no_invoice}}</td>
                        <td>
                            <img src="{{asset('storage/invoice/'.$item->profil)}}" width="100" height="100" alt="">
                        </td>
                        <td>{{ $item->expired_date}}</td>
                        <td>
                            <select name="status" id="status">
                                <option value="0" {{$item->status == 0 ? 'selected' : ''}}>Belum bayar</option>
                                <option value="1" {{$item->status == 1 ? 'selected' : ''}}>Sudah bayar</option>
                            </select>
                        </td>
                        <td>{{$item->members_id}}</td>
                        <td>
                            <input type="submit" value="Ubah Status" class="btn btn-sm btn-warning">
                        </td>
                    </tr>
                </form>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
