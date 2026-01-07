@extends('layouts.main')

@section('title', 'Tambah Hewan')

@section('content')
    <h3>Tambah Hewan</h3>

    <form action="{{ route('admin.hewan.store') }}" method="POST">
        @csrf

        <label>Nama Hewan</label>
        <input type="text" name="nama_hewan" required>

        <label>Jenis</label>
        <input type="text" name="jenis" required>

        <button type="submit">Simpan</button>
    </form>
@endsection