<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1a453b">
    <meta name="description"
        content="Your digital villa guest guide: Wi-Fi, villa team, meals, safety and helpful information.">
    <title>
        @yield('title')
    </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('includes.guest.script')
</head>

<body>
    @include('includes.guest.svg-file')

    @include('includes.guest.header')

    <main id="home" class="site-container container-fluid">
        @yield('contents')

    </main>

    @include('includes.guest.footer')

    {{-- @include('includes.guest.floating-wifi')

    <form id="wifiConnectForm" method="GET" class="d-none">
        <input type="hidden" name="accepted" value="1">
    </form> --}}
</body>

</html>
