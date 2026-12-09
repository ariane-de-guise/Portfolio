@props(['video', 'nom'])

@php($langue = app()->getLocale())
@php($fichier = asset('videos/' . $video . '.mp4'))

<section aria-labelledby="titre-video" class="flex flex-col gap-6">
    <h2 id="titre-video" class="font-titre text-3xl font-extrabold">{{ __('site.projet.video') }}</h2>
    <video
        controls
        playsinline
        preload="none"
        poster="{{ asset('videos/' . $video . '.webp') }}"
        width="1920"
        height="1080"
        aria-label="{{ __('site.projet.video_libelle', ['nom' => $nom]) }}"
        class="block aspect-video h-auto w-full rounded-[20px] border-2 border-encre bg-nuage shadow-carte"
    >
        <source src="{{ $fichier }}" type="video/mp4">
        @foreach (['fr' => 'Français', 'en' => 'English'] as $code => $libelle)
            <track
                kind="subtitles"
                src="{{ asset('videos/' . $video . '.' . $code . '.vtt') }}"
                srclang="{{ $code }}"
                label="{{ $libelle }}"
                @if ($code === $langue) default @endif
            >
        @endforeach
        <a href="{{ $fichier }}" class="font-semibold text-lien hover:underline">{{ __('site.projet.video_lien') }}</a>
    </video>
</section>
