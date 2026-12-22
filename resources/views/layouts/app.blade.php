@php
    $themePrimary = $setting('primary_color', '#365e3e');
    $themePrimaryDark = $setting('primary_dark_color', '#28462e');
    $themeAccent = $setting('accent_color', '#d97d25');
    $themeBodyBg = $setting('body_bg_color', '#ffffff');
    $themeAltBg = $setting('section_alt_bg_color', '#fafbfa');
    $themeText = $setting('text_color', '#4b5563');
    $themeHeading = $setting('heading_color', '#365e3e');
    $themeFont = $setting('font_family', 'Plus Jakarta Sans');
    $themeFontUrl = str_replace(' ', '+', $themeFont);
    $siteTitleDefault = $setting('site_title', 'WAnA - Warna Asri Untuk Alam');
    $metaDesc = $setting('meta_description', 'Warna Asri Untuk Alam (WAnA) - Gerakan anak muda Aceh untuk pelestarian alam dan pemberdayaan komunitas.');
    $customCss = $setting('custom_css', '');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $metaDesc }}">
    <title>@yield('title', $siteTitleDefault)</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ $themeFontUrl }}:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        forest: '{{ $themePrimary }}',
                        forest_light: '{{ $themePrimaryDark }}',
                        orange_wana: '{{ $themeAccent }}',
                    }
                }
            }
        }
    </script>

    <!-- Dynamic Theme Variables & Content-Scoped Overrides (Header & Footer Remain Fixed) -->
    <style>
        :root {
            --wana-primary: {{ $themePrimary }};
            --wana-primary-dark: {{ $themePrimaryDark }};
            --wana-accent: {{ $themeAccent }};
            --wana-bg: {{ $themeBodyBg }};
            --wana-alt-bg: {{ $themeAltBg }};
            --wana-text: {{ $themeText }};
            --wana-heading: {{ $themeHeading }};
            --wana-font: "{{ $themeFont }}", "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
        }

        main {
            font-family: var(--wana-font);
            background-color: var(--wana-bg);
            color: var(--wana-text);
        }

        /* Dynamic color overrides scoped strictly inside <main> so Header & Footer stay intact */
        main .bg-\[\#365e3e\] { background-color: var(--wana-primary) !important; }
        main .hover\:bg-\[\#28462e\]:hover { background-color: var(--wana-primary-dark) !important; }
        main .text-\[\#365e3e\] { color: var(--wana-heading) !important; }
        main .bg-\[\#d97d25\] { background-color: var(--wana-accent) !important; }
        main .text-\[\#d97d25\] { color: var(--wana-accent) !important; }
        main .bg-\[\#fafbfa\] { background-color: var(--wana-alt-bg) !important; }
        @if(strtolower($themeBodyBg) !== '#ffffff')
        main > section.bg-white,
        main > div.bg-white { background-color: var(--wana-bg) !important; }
        @endif
        @if(strtolower($themeText) !== '#4b5563')
        main .text-gray-600 { color: var(--wana-text) !important; }
        @endif

        {!! $customCss !!}
    </style>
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
