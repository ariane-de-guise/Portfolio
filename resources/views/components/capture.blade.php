@props(['capture', 'grande' => false])

@php([$largeur, $hauteur] = getimagesize(public_path('images/projets/' . $capture['image'])) ?: [null, null])
@php($source = asset('images/projets/' . $capture['image']))
@php($identifiant = 'legende-' . pathinfo($capture['image'], PATHINFO_FILENAME))
@php($large = $largeur && $hauteur && $largeur / $hauteur > 1.8)

<figure class="flex flex-col gap-3">
    <a
        href="{{ $source }}"
        data-agrandir
        data-legende="{{ $capture['legende'] }}"
        aria-label="{{ __('site.projet.agrandir') }}"
        aria-describedby="{{ $identifiant }}"
        class="group block cursor-zoom-in focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-encre"
    >
        <span
            @class([
                'block border-2 border-encre bg-nuage transition group-hover:-translate-y-1',
                'overflow-hidden' => ! $large,
                'rounded-[20px] shadow-carte' => $grande,
                'rounded-2xl shadow-petite group-hover:shadow-carte' => ! $grande,
                'overflow-x-auto overscroll-x-contain sm:overflow-hidden' => $large,
            ])
        >
            <img
                src="{{ $source }}"
                alt=""
                width="{{ $largeur }}"
                height="{{ $hauteur }}"
                @unless ($grande) loading="lazy" @endunless
                decoding="async"
                @class([
                    'block h-auto w-full',
                    'max-h-[480px] object-contain' => ! $grande && ! $large,
                    'max-w-none min-w-[660px] sm:max-w-full sm:min-w-0' => $large,
                ])
            >
        </span>
    </a>
    @if ($large)
        <p aria-hidden="true" class="-mt-1 text-xs font-semibold text-brume sm:hidden">{{ __('site.projet.glisser') }}</p>
    @endif
    <figcaption id="{{ $identifiant }}" class="text-sm text-ardoise">{{ $capture['legende'] }}</figcaption>
</figure>
