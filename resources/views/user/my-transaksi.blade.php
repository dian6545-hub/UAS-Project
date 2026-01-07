@extends('layouts.main')

@section('title', 'Transaksi Saya')

@section('content')
<h3>Riwayat Transaksi</h3>

<table border="1">
    <tr>
        <th>Tanggal</th>
        <th>Layanan</th>
        <th>Total</th>
    </tr>
    @foreach($transaksi as $t)
    <tr>
        <td>{{ $t->tanggal }}</td>
        <td>{{ $t->layanan }}</td>
        <td>{{ $t->total }}</td>
    </tr>
    @endforeach
</table>
@endsection
