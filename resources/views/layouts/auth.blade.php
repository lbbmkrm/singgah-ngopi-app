<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
        rel="icon"
        href="{{ asset('images/singgah-ngopi-logo.png') }}"
        type="image/png"
    />
    <title>{{ $title ?? 'Masuk' }} — Singgah Ngopi</title>
    @vite (['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-background">
    {{ $slot }}
    @livewireScripts
</body>
</html>
