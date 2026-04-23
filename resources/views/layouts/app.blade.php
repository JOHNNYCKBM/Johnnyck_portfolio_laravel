<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Johnnyck</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    
</head>

<body>

@include('partials.header')

@yield('content')

@include('partials.footer')
<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>

