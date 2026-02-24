<?php
// resources/views/static_pages/thankyou.blade.php
?>
    <!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Thank you!</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" />
    <!-- Styles / Script -->
    @if(file_exists(public_path('build/manifest.json'))
        || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            /* Styles */
        </style>
    @endif
</head>
<body>
<h1 class="text-4xl text-pink-500">
    Thank You!
</h1>
<a href="{{ route('static.thank-you') }}"
class="text-2xl">

</a>
</body>
</html>
