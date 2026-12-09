<section
    id="contact"
    aria-labelledby="titre-contact"
    class="mb-16 flex scroll-mt-6 flex-wrap items-center justify-between gap-6 rounded-3xl border-2 border-encre bg-bleu p-8 text-white shadow-carte sm:p-12"
>
    <div class="flex flex-col gap-2">
        <h2 id="titre-contact" class="font-titre text-3xl font-extrabold sm:text-[40px]">{{ __('site.contact.titre') }}</h2>
        <p class="text-base text-[#e4ebff]">{{ __('site.contact.sous_titre') }}</p>
    </div>
    <ul class="flex flex-wrap gap-3 font-semibold">
        @foreach ([
                ['ariane@adegiz.com', 'mailto:ariane@adegiz.com', 'bg-surface'],
                ['GitHub', 'https://github.com/ariane-de-guise', 'bg-menthe'],
                ['LinkedIn', 'https://www.linkedin.com/in/ariane-de-guise-a52237455/', 'bg-lavande'],
            ]
            as [$libelle, $adresse, $couleur])
            <li>
                <a
                    href="{{ $adresse }}"
                    @unless (str_starts_with($adresse, 'mailto:')) rel="me noopener" @endunless
                    class="{{ $couleur }} inline-block rounded-xl border-2 border-encre px-5 py-3 text-encre no-underline shadow-autocollant transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                >
                    {{ $libelle }}
                </a>
            </li>
        @endforeach
    </ul>
</section>
