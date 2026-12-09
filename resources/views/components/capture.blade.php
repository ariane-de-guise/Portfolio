@props(['capture', 'grande' => false])

@php($chemin = 'images/projets/' . $capture['image'])
@php([$largeur, $hauteur] = getimagesize(public_path($chemin)) ?: [null, null])
@php($source = asset($chemin))
@php($telephone = preg_replace('/\.webp$/', '-telephone.webp', $chemin))
@php([$largeurTelephone, $hauteurTelephone] = is_file(public_path($telephone)) ? getimagesize(public_path($telephone)) : [null, null])
@php($identifiant = 'legende-' . pathinfo($capture['image'], PATHINFO_FILENAME))

<figure class="flex flex-col gap-3">
    <a
        href="{{ $source }}"
        data-agrandir
        data-legende="{{ $capture['legende'] }}"
        aria-label="{{ __('site.projet.agrandir') }}"
        aria-describedby="{{ $identifiant }}"
        @class([
            'block cursor-zoom-in overflow-hidden border-2 border-encre bg-nuage transition hover:-translate-y-1 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-encre',
            'rounded-[20px] shadow-carte' => $grande,
            'rounded-2xl shadow-petite hover:shadow-carte' => ! $grande,
        ])
    >
        <picture>
            @if ($largeurTelephone)
                <source
                    media="(max-width: 639px)"
                    srcset="{{ asset($telephone) }}"
                    width="{{ $largeurTelephone }}"
                    height="{{ $hauteurTelephone }}"
                >
            @endif
            <img
                src="{{ $source }}"
                alt=""
                width="{{ $largeur }}"
                height="{{ $hauteur }}"
                @unless ($grande) loading="lazy" @endunless
                decoding="async"
                @class([
                    'block h-auto w-full',
                    'max-h-[480px] object-contain' => ! $grande && ! $largeurTelephone,
                ])
            >
        </picture>
    </a>
    <figcaption id="{{ $identifiant }}" class="text-sm text-ardoise">{{ $capture['legende'] }}</figcaption>
</figure>
