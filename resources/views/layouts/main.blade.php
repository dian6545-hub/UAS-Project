<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <header>
        <h2>PetShop App</h2>
        <nav>
            <a href="/">Home</a>
        </nav>
    </header>

    <div class="container">
        @yield('content')
    </div>

</body>
</html>
