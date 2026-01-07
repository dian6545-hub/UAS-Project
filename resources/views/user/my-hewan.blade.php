@extends('layouts.main')

@section('title', 'Hewan Saya')

@section('content')
<h3>Hewan Saya</h3>

<ul>
    @foreach($hewan as $h)
        <li>{{ $h->nama }} - {{ $h->jenis }}</li>
    @endforeach
</ul>
@endsection
