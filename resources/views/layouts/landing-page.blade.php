<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
        rel="icon"
        href="{{ asset('images/singgah-ngopi-logo.png') }}"
        type="image/png"
    />
    <title>Singgah Ngopi</title>
    @vite (['resources/css/app.css', 'resources/js/app.js'])
    <script
        defer
        src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"
    ></script>
    @livewireStyles
</head>
<body
    class="bg-background text-text-dark font-sans leading-relaxed antialiased"
>
    {{ $slot }}

    @livewireScripts
</body>
</html>
