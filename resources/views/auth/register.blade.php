@extends('layouts.main')

@section('title', 'Register')

@section('content')
<h3>Register</h3>

<form action="{{ route('register.process') }}" method="POST">
    @csrf

    <label>Nama</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Daftar</button>
</form>
@endsection
