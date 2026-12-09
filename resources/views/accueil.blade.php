<x-layouts.site>
    <header class="flex flex-col gap-7 pt-12 pb-20 sm:pt-18 sm:pb-24">
        <div class="flex flex-wrap gap-3">
            @foreach (__('site.accueil.pastilles') as $pastille)
                <x-pastille :class="['-rotate-3 bg-menthe', 'rotate-2 bg-lavande', '-rotate-1 bg-surface'][$loop->index % 3]">
                    {{ $pastille }}
                </x-pastille>
            @endforeach
        </div>

        <h1
            class="max-w-[980px] font-titre text-[2.5rem] leading-[0.98] font-extrabold tracking-[-0.025em] sm:text-7xl lg:text-[84px]"
        >
            {{ __('site.accueil.titre') }}
        </h1>

        <div class="flex flex-wrap items-end gap-8">
            <p class="max-w-[640px] flex-[999_1_480px] text-lg leading-relaxed text-ardoise sm:text-xl">
                {{ __('site.accueil.intro') }}
            </p>
            <p class="flex-[1_1_220px] -rotate-4 font-main text-3xl leading-tight text-lien">
                {{ __('site.accueil.psst') }}
            </p>
        </div>
    </header>

    <section id="chatvardage" aria-labelledby="titre-chatvardage" class="flex scroll-mt-6 flex-col gap-7 pb-24">
        <div class="flex flex-wrap items-baseline gap-4">
            <h2 id="titre-chatvardage" class="font-titre text-4xl font-extrabold sm:text-[52px]">Chatvardage</h2>
            <span class="-rotate-2 font-main text-[28px] text-lien" aria-hidden="true">{{ __('site.accueil.chatvardage_note') }}</span>
        </div>

        <div class="flex flex-wrap items-stretch gap-6">
            <article
                class="flex min-w-0 flex-[999_1_560px] flex-col overflow-hidden rounded-[20px] border-2 border-encre bg-surface shadow-carte"
            >
                <picture>
                    <source
                        media="(max-width: 639px)"
                        srcset="{{ asset('images/projets/chatvardage-telephone.webp') }}"
                        width="1000"
                        height="1481"
                    >
                    <img
                        src="{{ asset('images/projets/chatvardage.webp') }}"
                        alt="{{ __('site.accueil.chatvardage_image') }}"
                        width="1600"
                        height="770"
                        class="block h-auto w-full border-b-2 border-encre bg-nuage"
                    >
                </picture>

                <div class="flex flex-col gap-5 border-b-2 border-encre bg-nuage p-5 sm:p-8">
                    <p class="-rotate-2 font-main text-2xl text-lien">{{ __('site.accueil.trajet') }}</p>
                    <div class="grid grid-cols-2 gap-4 sm:flex sm:flex-col sm:gap-5">
                        @foreach (__('site.accueil.trajets') as $trajet => $etapes)
                            @php($couleurs = $loop->first ? ['bg-surface', 'bg-azur', 'bg-menthe'] : ['bg-surface', 'bg-lavande', 'bg-bleu text-white'])
                            <ol
                                aria-label="{{ $trajet }}"
                                class="flex flex-col items-start gap-1 text-[13px] font-semibold sm:flex-row sm:flex-wrap sm:items-center sm:gap-2 sm:text-base"
                            >
                                @foreach ($etapes as $etape)
                                    <li class="flex flex-col items-start gap-1 sm:flex-row sm:items-center sm:gap-2">
                                        <span
                                            class="{{ $couleurs[$loop->index] }} rounded-xl border-2 border-encre px-2.5 py-1.5 shadow-autocollant sm:px-3"
                                        >
                                            {{ $etape }}
                                        </span>
                                        @unless ($loop->last)
                                            <span aria-hidden="true" class="ml-4 text-ardoise sm:ml-0">
                                                <span class="sm:hidden">↓</span>
                                                <span class="hidden sm:inline">→</span>
                                            </span>
                                        @endunless
                                    </li>
                                @endforeach
                            </ol>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-1 flex-col gap-3.5 p-7">
                    <p class="text-[17px] leading-relaxed text-ardoise">{{ __('site.accueil.chatvardage_texte') }}</p>
                    <ul aria-label="{{ __('site.accueil.technologies') }}" class="flex flex-wrap gap-2">
                        @foreach (['Docker Compose', 'GitHub Actions', 'Trivy', 'Nginx', 'Cloudflare Tunnel', 'PostgreSQL', 'Redis', 'Sentry', 'LiveKit'] as $techno)
                            <li class="rounded-lg bg-ciel px-3 py-1.5 text-[13px] font-medium">{{ $techno }}</li>
                        @endforeach
                    </ul>
                    <a
                        href="{{ route('projets.show', 'chatvardage') }}"
                        class="mt-auto self-start pt-2 font-semibold text-lien hover:underline"
                    >
                        {{ __('site.accueil.voir_detail') }}
                    </a>
                </div>
            </article>

            <div class="flex flex-[1_1_340px] flex-col gap-4">
                <h3 class="font-titre text-[22px] font-extrabold">{{ __('site.accueil.monte_titre') }}</h3>
                @foreach (__('site.accueil.monte') as [$titre, $texte])
                    <div
                        @class([
                            'flex flex-col gap-1 rounded-2xl border-2 border-encre p-[18px]',
                            ['bg-menthe', 'bg-azur', 'bg-lavande', 'bg-surface'][$loop->index % 4],
                        ])
                    >
                        <h4 class="text-base font-semibold">{{ $titre }}</h4>
                        <p class="text-sm leading-normal">{{ $texte }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="projets" aria-labelledby="titre-projets" class="flex scroll-mt-6 flex-col gap-7 pb-24">
        <div class="flex flex-wrap items-baseline gap-4">
            <h2 id="titre-projets" class="font-titre text-4xl font-extrabold sm:text-[44px]">{{ __('site.accueil.projets_titre') }}</h2>
            <span class="font-main text-[26px] text-lien" aria-hidden="true">{{ __('site.accueil.projets_note') }}</span>
        </div>

        <div class="grid grid-cols-[repeat(auto-fill,minmax(260px,1fr))] gap-5">
            @foreach ($projets as $projet)
                @unless ($projet['vedette'])
                    <x-carte-projet :projet="$projet" />
                @endunless
            @endforeach
        </div>
    </section>
</x-layouts.site>
