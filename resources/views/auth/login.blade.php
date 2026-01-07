@extends('layouts.main')

@section('title', 'Login')

@section('content')
<h3>Login</h3>

<form action="{{ route('login.process') }}" method="POST">
    @csrf
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Masuk</button>
</form>
@endsection
