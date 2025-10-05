<!DOCTYPE html>
<html>
<head>
    <title>Livewire To-Do App</title>
    @livewireStyles
</head>
<body>
    <nav style="background:#f3f3f3;padding:10px;">
        <a href="{{ route('home') }}">Home</a> |
        <a href="{{ route('about') }}">About Us</a> |
        <a href="{{ route('contact') }}">Contact Us</a>
    </nav>

    <div style="padding:20px;">
        @yield('content')
    </div>

    @livewireScripts
</body>
</html>
