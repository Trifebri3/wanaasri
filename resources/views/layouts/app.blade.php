<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Warna Asri Untuk Alam (WAnA) - Gerakan anak muda Aceh untuk pelestarian alam dan pemberdayaan komunitas.">
    <title>@yield('title', 'WAnA - Warna Asri Untuk Alam')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        /* Hijau tua deep forest khas WAnA */
                        forest: '#365e3e',
                        /* Hijau gelap sedikit lebih terang untuk hover */
                        forest_light: '#28462e',
                        /* Golden brown WAnA highlight */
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

    @stack('scripts')

</body>
</html>

