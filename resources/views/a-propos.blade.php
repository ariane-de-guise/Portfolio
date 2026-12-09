<x-layouts.site :contact="false" :titre="__('site.a_propos.titre') . ' · adegiz'" :description="__('site.a_propos.description')">
    <article class="flex flex-col gap-14 pt-6 pb-24">
        <header class="flex flex-col gap-6">
            <div class="flex flex-wrap gap-3">
                @foreach (__('site.a_propos.pastilles') as $pastille)
                    <x-pastille :class="['-rotate-2 bg-menthe', 'rotate-1 bg-lavande'][$loop->index % 2]">{{ $pastille }}</x-pastille>
                @endforeach
            </div>
            <h1 class="font-titre text-[2.75rem] leading-none font-extrabold tracking-[-0.02em] sm:text-7xl">
                {{ __('site.a_propos.titre') }}
            </h1>
        </header>

        <div class="flex flex-wrap gap-10">
            <section aria-labelledby="titre-moi" class="flex min-w-0 flex-[999_1_520px] flex-col gap-4">
                <h2 id="titre-moi" class="font-titre text-3xl font-extrabold">
                    {{ __('site.a_propos.alias') }}
                    <span class="text-bleu">adegiz</span>
                </h2>
                @foreach (__('site.a_propos.paragraphes') as $paragraphe)
                    <p class="text-[17px] leading-relaxed text-ardoise">{{ $paragraphe }}</p>
                @endforeach
                <p class="-rotate-1 self-start font-main text-3xl text-lien">{{ __('site.a_propos.slogan') }}</p>
            </section>

            <aside
                aria-labelledby="titre-site"
                class="flex flex-[1_1_300px] flex-col gap-4 self-start rounded-2xl border-2 border-encre bg-surface p-6 shadow-petite"
            >
                <h2 id="titre-site" class="font-titre text-[22px] font-extrabold">{{ __('site.a_propos.site_titre') }}</h2>
                <ul class="flex flex-col gap-2 text-sm leading-normal text-ardoise">
                    @foreach (__('site.a_propos.site') as $ligne)
                        <li class="flex gap-3">
                            <span aria-hidden="true" class="text-lien">✦</span>
                            <span>{{ $ligne }}</span>
                        </li>
                    @endforeach
                </ul>
                <a
                    href="https://github.com/ariane-de-guise/Portfolio"
                    rel="noopener"
                    class="self-start text-sm font-semibold text-lien hover:underline"
                >
                    {{ __('site.a_propos.code_site') }}
                </a>
            </aside>
        </div>

        <section aria-labelledby="titre-liens" class="flex flex-col gap-6">
            <h2 id="titre-liens" class="font-titre text-3xl font-extrabold">{{ __('site.a_propos.liens_titre') }}</h2>
            <ul class="grid grid-cols-[repeat(auto-fill,minmax(240px,1fr))] gap-5">
                @foreach ([
                        [__('site.a_propos.courriel'), 'ariane@adegiz.com', 'mailto:ariane@adegiz.com', 'bg-surface'],
                        ['GitHub', 'ariane-de-guise', 'https://github.com/ariane-de-guise', 'bg-menthe'],
                        ['LinkedIn', 'Ariane De Guise', 'https://www.linkedin.com/in/ariane-de-guise-a52237455/', 'bg-lavande'],
                    ]
                    as [$titre, $libelle, $adresse, $couleur])
                    <li>
                        <a
                            href="{{ $adresse }}"
                            @unless (str_starts_with($adresse, 'mailto:')) rel="me noopener" @endunless
                            class="{{ $couleur }} flex flex-col gap-1 rounded-2xl border-2 border-encre p-5 text-encre no-underline shadow-petite transition hover:-translate-y-1 hover:shadow-carte"
                        >
                            <span class="text-xs font-semibold tracking-wide uppercase">{{ $titre }}</span>
                            <span class="font-titre text-xl font-extrabold">{{ $libelle }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </article>
</x-layouts.site>
