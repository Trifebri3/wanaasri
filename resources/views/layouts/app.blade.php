<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Warna Asri Untuk Alam (WAnA) - Gerakan anak muda Aceh untuk pelestarian alam dan pemberdayaan komunitas.">
    <title>@yield('title', 'WAnA - Warna Asri Untuk Alam')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        /* Hijau tua mahal (hampir hitam) */
                        forest: '#050a08',
                        /* Hijau gelap sedikit lebih terang untuk hover */
                        forest_light: '#0c1a14',
                        /* Orange elegan (tidak neon, lebih ke amber/terakota) */
                        orange_wana: '#d97d25',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col selection:bg-orange_wana selection:text-white">

    @include('layouts.header')

    <main class="flex-grow w-full">
        @yield('content')
    </main>

    @include('layouts.footer')

</body>
</html>
