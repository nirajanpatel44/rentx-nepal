<!DOCTYPE html>
<html lang="en">
@vite(['resources/css/app.css', 'resources/js/app.js'])

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('build/assets/style.css') }}">
    <title>rentXNepal</title>
</head>

<body>

    <header>
        <x-navbar/>
    </header>

    <main>
       

        {{$slot}}
        {{-- <x-index/> --}}

    </main>

    <footer>

    </footer>

</body>

</html>
