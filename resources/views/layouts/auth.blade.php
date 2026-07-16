{{-- resources/views/components/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Singgah Ngopi' }} — Singgah Ngopi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50" x-data="{ sidebarCollapsed: localStorage.getItem('sidebar-collapsed') === 'true' }"
      x-init="$watch('sidebarCollapsed', value => localStorage.setItem('sidebar-collapsed', value))">

    <div class="flex h-screen overflow-hidden">

            {{-- Content --}}
            <main class="flex-1 overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>