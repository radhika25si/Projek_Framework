<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan | Berkah Kue Admin</title>
    {{-- start css  --}}
    @include ('layouts.admin.css')
    {{-- end css  --}}
</head>

<body>
    <div class="layer"></div>
    <a class="skip-link sr-only" href="#skip-target">Skip to content</a>

    <div class="page-flex">
        {{-- start sidebar  --}}
        @include ('layouts.admin.sidebar')
        {{-- end sidebar  --}}

        <div class="main-wrapper">
            {{-- start header  --}}
            @include ('layouts.admin.header')
            {{-- end header  --}}
            {{-- start main content  --}}
            @yield('content')   
            {{-- end main content  --}}
            {{-- start footer  --}}
           @include('layouts.admin.footer')
            {{-- end footer  --}}
        </div>
    </div>
    {{-- start js  --}}
   @include('layouts.admin.js')
    {{-- end js  --}}
</body>

</html>
