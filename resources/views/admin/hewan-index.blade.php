@extends('layouts.main')

@section('title', 'Data Hewan')

@section('content')
    <h3>Data Hewan</h3>

    <a href="{{ route('admin.hewan.create') }}">+ Tambah Hewan</a>

    <table border="1">
        <tr>
            <th>Nama Hewan</th>
            <th>Jenis</th>
            <th>Aksi</th>
        </tr>
        @foreach($hewan as $h)
        <tr>
            <td>{{ $h->nama_hewan }}</td>
            <td>{{ $h->jenis }}</td>
            <td>
                <a href="{{ route('admin.hewan.edit', $h->id) }}">Edit</a>
            </td>
        </tr>
        @endforeach
    </table>
@endsection