@props([
    'titre' => 'Ariane De Guise · adegiz',
    'description' => 'Développeuse polyvalente en route vers le DevOps. Chatvardage, infra, CI/CD et le reste du tiroir.',
    'contact' => true,
])

<!DOCTYPE html>
<html lang="fr-CA">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $titre }}</title>
        <meta name="description" content="{{ $description }}">
        <meta name="theme-color" content="#e9f2ff" media="(prefers-color-scheme: light)">
        <meta name="theme-color" content="#0b1322" media="(prefers-color-scheme: dark)">
        <script>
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
