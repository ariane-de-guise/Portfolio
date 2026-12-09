<x-layouts.site :titre="$projet['nom']" :description="$projet['accroche']">
    <article class="flex flex-col gap-14 pt-6 pb-24">
        <header class="flex flex-col gap-6">
            <a href="{{ route('accueil') }}#projets" class="self-start text-sm font-semibold text-lien hover:underline">
                {{ __('site.projet.tous') }}
            </a>

            <span
                class="{{ $projet['couleur'] }} -rotate-2 self-start rounded-full border-2 border-encre px-3.5 py-1.5 text-sm font-semibold"
            >
                {{ $projet['etiquette'] }}
            </span>

            <h1 class="font-titre text-[2.75rem] leading-none font-extrabold tracking-[-0.02em] sm:text-7xl">
                {{ $projet['nom'] }}
            </h1>

            <p class="max-w-[720px] text-lg leading-relaxed text-ardoise sm:text-xl">{{ $projet['accroche'] }}</p>

            @if (! empty($projet['contexte']))
                <dl class="flex flex-wrap gap-3">
                    @foreach ($projet['contexte'] as $libelle => $valeur)
                        <div class="rounded-xl border-2 border-encre bg-surface px-4 py-2">
                            <dt class="text-xs font-semibold tracking-wide text-brume uppercase">{{ $libelle }}</dt>
                            <dd class="text-sm font-semibold">{{ $valeur }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            @if (! empty($projet['liens']))
                <ul class="flex flex-wrap gap-3">
                    @foreach ($projet['liens'] as [$libelle, $adresse])
                        <li>
                            <a
                                href="{{ $adresse }}"
                                rel="noopener"
                                class="inline-block rounded-xl border-2 border-encre bg-menthe px-4 py-2 font-semibold text-encre no-underline shadow-autocollant transition hover:-translate-y-0.5"
                            >
                                {{ $libelle }} ↗
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </header>

        @if ($projet['video'])
            <x-video :video="$projet['video']" :nom="$projet['nom']" />
        @endif

        @isset($projet['captures'][0])
            <x-capture :capture="$projet['captures'][0]" :grande="true" />
        @endisset

        <div class="flex flex-wrap gap-10">
            <section aria-labelledby="titre-description" class="flex min-w-0 flex-[999_1_520px] flex-col gap-4">
                <h2 id="titre-description" class="font-titre text-3xl font-extrabold">{{ __('site.projet.description') }}</h2>
                @foreach ($projet['description'] as $paragraphe)
                    <p class="text-[17px] leading-relaxed text-ardoise">{{ $paragraphe }}</p>
                @endforeach

                @if (! empty($projet['fonctionnalites']))
                    <h3 class="pt-4 font-titre text-[22px] font-extrabold">{{ __('site.projet.fonctionnalites') }}</h3>
                    <ul class="flex flex-col gap-2">
                        @foreach ($projet['fonctionnalites'] as $fonctionnalite)
                            <li class="flex gap-3 text-[17px] leading-relaxed text-ardoise">
                                <span aria-hidden="true" class="text-lien">✦</span>
                                <span>{{ $fonctionnalite }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <aside aria-labelledby="titre-technos" class="flex flex-[1_1_280px] flex-col gap-4">
                <h2 id="titre-technos" class="font-titre text-[22px] font-extrabold">{{ __('site.projet.technos') }}</h2>
                <ul class="flex flex-wrap gap-2">
                    @foreach ($projet['technos'] as $techno)
                        <li class="rounded-lg border-2 border-encre bg-surface px-3 py-1.5 text-sm font-medium">{{ $techno }}</li>
                    @endforeach
                </ul>
            </aside>
        </div>

        @if (! empty($projet['defis']))
            <section aria-labelledby="titre-defis" class="flex flex-col gap-6">
                <div class="flex flex-wrap items-baseline gap-4">
                    <h2 id="titre-defis" class="font-titre text-3xl font-extrabold">{{ __('site.projet.defis') }}</h2>
                    <span class="-rotate-2 font-main text-2xl text-lien" aria-hidden="true">{{ __('site.projet.defis_note') }}</span>
                </div>
                <div class="grid grid-cols-[repeat(auto-fill,minmax(280px,1fr))] gap-5">
                    @foreach ($projet['defis'] as [$titre, $texte])
                        <div
                            @class([
                                'flex flex-col gap-2 rounded-2xl border-2 border-encre p-5',
                                ['bg-menthe', 'bg-azur', 'bg-lavande', 'bg-surface'][$loop->index % 4],
                            ])
                        >
                            <h3 class="text-base font-semibold">{{ $titre }}</h3>
                            <p class="text-sm leading-normal">{{ $texte }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if (count($projet['captures'] ?? []) > 1)
            <section aria-labelledby="titre-captures" class="flex flex-col gap-6">
                <h2 id="titre-captures" class="font-titre text-3xl font-extrabold">{{ __('site.projet.captures') }}</h2>
                <div class="grid grid-cols-[repeat(auto-fill,minmax(min(100%,400px),1fr))] gap-6">
                    @foreach (array_slice($projet['captures'], 1) as $capture)
                        <x-capture :capture="$capture" />
                    @endforeach
                </div>
            </section>
        @endif
    </article>

    <dialog
        id="visionneuse"
        aria-label="{{ __('site.projet.image_agrandie') }}"
        class="m-0 h-dvh max-h-none w-screen max-w-none bg-transparent p-4 pt-16 backdrop:bg-[#0b1322]/98 open:flex sm:p-10 sm:pt-16"
    >
        <figure class="flex w-full flex-1 flex-col items-center justify-center gap-3">
            <img
                data-visionneuse-image
                src=""
                alt=""
                class="block max-h-[calc(100dvh-11rem)] max-w-full rounded-2xl border-2 border-encre bg-nuage object-contain sm:max-h-[calc(100dvh-13rem)]"
            >
            <figcaption data-visionneuse-legende class="line-clamp-3 max-w-[720px] shrink-0 text-center text-sm text-white"></figcaption>
        </figure>
        <button
            type="button"
            data-visionneuse-fermer
            aria-label="{{ __('site.projet.fermer') }}"
            class="fixed top-3 right-3 grid size-11 cursor-pointer place-items-center rounded-full border-2 border-encre bg-surface text-lg font-bold text-encre shadow-autocollant sm:top-5 sm:right-5"
        >
            ✕
        </button>
    </dialog>
</x-layouts.site>
