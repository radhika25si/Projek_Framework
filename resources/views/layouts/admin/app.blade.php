<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Berkah Kue Admin')</title>
    @include('layouts.admin.css')
</head>

<body>
    <div class="layer"></div>
    <a class="skip-link sr-only" href="#skip-target">Lewati ke konten utama</a>

    <div class="page-flex">
        @include('layouts.admin.sidebar')

        <div class="main-wrapper">
            @include('layouts.admin.header')
            @yield('content')
            @include('layouts.admin.footer')
        </div>
    </div>

    @include('layouts.admin.js')
</body>

</html>
