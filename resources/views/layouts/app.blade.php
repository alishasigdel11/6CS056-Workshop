<!DOCTYPE html>
<html>

<head>
    <title>@yield('title', 'Training Institute')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

    @include('components.navbar')

    <hr>

    @include('partials.errors')

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @yield('content')

</body>

</html>
