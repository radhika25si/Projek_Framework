<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Berkah Kue')</title>
    @include('layouts.guest.css')
</head>

<body style="background-color: #F6F4F0; min-height: 100vh; display: flex; flex-direction: column; margin: 0;">
    <main style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 32px 16px;">
        @yield('content')
    </main>

    @include('layouts.guest.js')
</body>

</html>
