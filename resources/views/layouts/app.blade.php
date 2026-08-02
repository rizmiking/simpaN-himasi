<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIMPANITIA')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- CSS Global --}}
    @include('layouts.styles')

    @stack('styles')

</head>

<body>

    <div class="app-wrapper">

        {{-- Sidebar --}}
        @include('layouts.sidebar')

        {{-- Main --}}
        <div class="main-wrapper">

            {{-- Navbar --}}
            @include('layouts.navbar')

            {{-- Content --}}
            <main class="content">

                @yield('content')

            </main>

            {{-- Footer --}}
            @include('layouts.footer')

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    @include('layouts.scripts')

    @stack('scripts')

</body>

</html>