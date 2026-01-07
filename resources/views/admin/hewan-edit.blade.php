@extends('layouts.main')

@section('title', 'Edit Hewan')

@section('content')
<h3>Edit Hewan</h3>

<form action="{{ route('admin.hewan.update', $hewan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Hewan</label>
    <input type="text" name="nama_hewan" value="{{ $hewan->nama_hewan }}" required>

    <label>Jenis</label>
    <input type="text" name="jenis" value="{{ $hewan->jenis }}" required>

    <button type="submit">Update</button>
</form>
@endsection