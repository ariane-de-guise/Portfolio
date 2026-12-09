@props([
    'titre' => null,
    'description' => null,
    'contact' => true,
])

<!DOCTYPE html>
<html lang="{{ __('site.html_lang') }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $titre ?? __('site.titre') }}</title>
        <meta name="description" content="{{ $description ?? __('site.description') }}">
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="16x16 32x32 48x48">
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
        <meta name="theme-color" content="#e9f2ff" media="(prefers-color-scheme: light)">
        <meta name="theme-color" content="#0b1322" media="(prefers-color-scheme: dark)">
        <script nonce="{{ Vite::cspNonce() }}">
            (() => {
                let choix = null;
                try {
                    choix = localStorage.getItem('theme');
                } catch {}
                const sombre = choix === 'sombre' || choix === 'clair' ? choix === 'sombre' : matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle('dark', sombre);
                document.querySelectorAll('meta[name="theme-color"]').forEach((balise) => {
                    balise.content = sombre ? '#0b1322' : '#e9f2ff';
                });
            })();
        </script>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-ciel font-sans text-encre antialiased">
        <div class="mx-auto max-w-[1200px] px-6 sm:px-10">
            <x-navigation />

            <main>
                {{ $slot }}
            </main>

            @if ($contact)
                <x-contact />
            @endif
        </div>
    </body>
</html>
