@extends('layouts.main')

@section('title', 'Edit Hewan')

@section('content')
<h3>Edit Hewan</h3>

<form action="{{ route('hewan.update', $hewan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Hewan</label>
    <input type="text" name="nama_hewan" value="{{ $hewan->nama_hewan }}" required>

    <label>Jenis Hewan</label>
    <input type="text" name="jenis" value="{{ $hewan->jenis }}" required>

    <label>Pemilik</label>
    <select name="pelanggan_id">
        @foreach($pelanggan as $p)
            <option value="{{ $p->id }}" {{ $p->id == $hewan->pelanggan_id ? 'selected' : '' }}>
                {{ $p->nama }}
            </option>
        @endforeach
    </select>

    <button type="submit">Update</button>
</form>
@endsection