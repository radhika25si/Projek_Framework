<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Berkah Kue')</title>
    {{-- start css --}}
    @include('layouts.guest.css')
    {{-- end css --}}
</head>

<body>
    <div class="layer"></div>
    <a class="skip-link sr-only" href="#skip-target">Skip to content</a>

    <div class="page-flex">
        {{-- start sidebar --}}
        @include('layouts.guest.sidebar')
        {{-- end sidebar --}}

        <div class="main-wrapper">
            {{-- start header --}}
            @include('layouts.guest.header')
            {{-- end header --}}

            {{-- start main content --}}
            <main class="main users chart-page" id="skip-target">
                @yield('content')
            </main>
            {{-- end main content --}}

            {{-- start footer --}}
            @include('layouts.guest.footer')
            {{-- end footer --}}
        </div>
    </div>

    {{-- start js --}}
    @include('layouts.guest.js')
    {{-- end js --}}
</body>

</html>
