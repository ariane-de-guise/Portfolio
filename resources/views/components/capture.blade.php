@props(['capture', 'grande' => false])

@php([$largeur, $hauteur] = getimagesize(public_path('images/projets/' . $capture['image'])) ?: [null, null])
@php($source = asset('images/projets/' . $capture['image']))
@php($identifiant = 'legende-' . pathinfo($capture['image'], PATHINFO_FILENAME))

<figure class="flex flex-col gap-3">
    <a
        href="{{ $source }}"
        data-agrandir
        data-legende="{{ $capture['legende'] }}"
        aria-label="{{ __('site.projet.agrandir') }}"
        aria-describedby="{{ $identifiant }}"
        class="group block cursor-zoom-in focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-encre"
    >
        <img
            src="{{ $source }}"
            alt=""
            width="{{ $largeur }}"
            height="{{ $hauteur }}"
            @unless ($grande) loading="lazy" @endunless
            decoding="async"
            @class([
                'h-auto w-full border-2 border-encre bg-nuage transition group-hover:-translate-y-1',
                'rounded-[20px] shadow-carte' => $grande,
                'max-h-[480px] rounded-2xl object-contain shadow-petite group-hover:shadow-carte' => ! $grande,
            ])
        >
    </a>
    <figcaption id="{{ $identifiant }}" class="text-sm text-ardoise">{{ $capture['legende'] }}</figcaption>
</figure>
