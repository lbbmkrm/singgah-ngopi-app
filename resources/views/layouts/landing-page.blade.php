<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Singgah Ngopi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="" x-data="{ sidebarCollapsed: localStorage.getItem('sidebar-collapsed') === 'true' }"
      x-init="$watch('sidebarCollapsed', value => localStorage.setItem('sidebar-collapsed', value))">

<div class="flex h-screen overflow-hidden">
    {{-- Content --}}
    <main class="flex-1 overflow-y-auto">
        {{ $slot }}
    </main>
</div>

@livewireScripts
</body>
</html>
