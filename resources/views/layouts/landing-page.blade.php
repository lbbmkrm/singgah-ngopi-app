<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    {{-- SEO Metadata --}}
    <title>Singgah Ngopi | Kedai Kopi di Sei Mencirim</title>

    <meta
        name="description"
        content="Singgah Ngopi adalah kedai kopi lokal di Desa Sei Mencirim, Kecamatan Sunggal. Nikmati kopi sanger dan pilihan minuman lainnya dalam suasana santai dan akrab."
    />

    <meta name="robots" content="index, follow" />

    <link rel="canonical" href="https://singgah-ngopi.lbbmkrm.me/" />

    {{-- Open Graph --}}
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Singgah Ngopi" />
    <meta
        property="og:title"
        content="Singgah Ngopi | Kedai Kopi di Sei Mencirim"
    />
    <meta
        property="og:description"
        content="Singgah Ngopi adalah kedai kopi lokal di Desa Sei Mencirim, Kecamatan Sunggal. Nikmati kopi sanger dan pilihan minuman lainnya dalam suasana santai dan akrab."
    />
    <meta property="og:url" content="https://singgah-ngopi.lbbmkrm.me/" />
    <meta
        property="og:image"
        content="https://singgah-ngopi.lbbmkrm.me/images/singgah-ngopi-logo.png"
    />

    {{-- Local business structured data --}}
    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "CafeOrCoffeeShop",
            "name": "Singgah Ngopi",
            "url": "https://singgah-ngopi.lbbmkrm.me/",
            "image": "https://singgah-ngopi.lbbmkrm.me/images/singgah-ngopi-logo.png",
            "description": "Kedai kopi lokal di Desa Sei Mencirim, Kecamatan Sunggal, Kabupaten Deli Serdang. Menyajikan kopi sanger, minuman kopi, minuman non-kopi, dan camilan dalam suasana santai dan akrab.",
            "foundingDate": "2018",
            "address": {
                "@type": "PostalAddress",
                "addressLocality": "Desa Sei Mencirim",
                "addressRegion": "Kecamatan Sunggal, Kabupaten Deli Serdang",
                "addressCountry": "ID"
            }
        }
    </script>

    {{-- Favicon --}}
    <link
        rel="icon"
        href="{{ asset('images/singgah-ngopi-logo.png') }}"
        type="image/png"
    />

    @vite (['resources/css/app.css', 'resources/js/app.js'])

    <script
        defer
        src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"
    ></script>

    @livewireStyles
    @stack('meta')
</head>
<body
    class="bg-background text-text-dark font-sans leading-relaxed antialiased"
>
    {{ $slot }}

    @livewireScripts
</body>
</html>
