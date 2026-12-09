<x-layouts.site>
    <header class="flex flex-col gap-7 pt-12 pb-20 sm:pt-18 sm:pb-24">
        <div class="flex flex-wrap gap-3">
            <x-pastille class="-rotate-3 bg-menthe">en route vers le DevOps</x-pastille>
            <x-pastille class="rotate-2 bg-lavande">stage : 31 mars au 25 mai 2027</x-pastille>
            <x-pastille class="-rotate-1 bg-surface">Montréal, Québec</x-pastille>
        </div>

        <h1
            class="max-w-[980px] font-titre text-[2.5rem] leading-[0.98] font-extrabold tracking-[-0.025em] sm:text-7xl lg:text-[84px]"
        >
            De la PR à la prod, sans un clic.
        </h1>

        <div class="flex flex-wrap items-end gap-8">
            <p class="max-w-[640px] flex-[999_1_480px] text-lg leading-relaxed text-ardoise sm:text-xl">
                Web, mobile, Laravel, C#, ESP32 : j'aime toucher à tout. Mais ce qui m'allume le plus, c'est
                l'infra : faire en sorte que le code se teste, se construit et se déploie tout seul, sans drame.
            </p>
            <p class="flex-[1_1_220px] -rotate-4 font-main text-3xl leading-tight text-lien">
                psst : ce site roule sur mon propre VPS
            </p>
        </div>
    </header>

    <section id="chatvardage" aria-labelledby="titre-chatvardage" class="flex scroll-mt-6 flex-col gap-7 pb-24">
        <div class="flex flex-wrap items-baseline gap-4">
            <h2 id="titre-chatvardage" class="font-titre text-4xl font-extrabold sm:text-[52px]">Chatvardage</h2>
            <span class="-rotate-2 font-main text-[28px] text-lien" aria-hidden="true">← le gros morceau</span>
        </div>

        <div class="flex flex-wrap items-stretch gap-6">
            <article
                class="flex min-w-0 flex-[999_1_560px] flex-col overflow-hidden rounded-[20px] border-2 border-encre bg-surface shadow-carte"
            >
                <img
                    src="{{ asset('images/projets/chatvardage.webp') }}"
                    alt="Chatvardage sur ordinateur et sur Android : la même conversation privée, synchronisée en temps réel"
                    width="1600"
                    height="770"
                    class="w-full border-b-2 border-encre bg-nuage"
                >

                <div class="flex flex-col gap-5 border-b-2 border-encre bg-nuage p-5 sm:p-8">
                    <p class="-rotate-2 font-main text-2xl text-lien">le trajet d'un commit</p>
                    <div class="grid grid-cols-2 gap-4 sm:flex sm:flex-col sm:gap-5">
                        @foreach ([
                                'Vers dev' => [
                                    ['PR fusionnée', 'bg-surface'],
                                    ['CI + Trivy', 'bg-azur'],
                                    ['dev', 'bg-menthe'],
                                ],
                                'Vers prod' => [
                                    ['fusion vers main', 'bg-surface'],
                                    ['sauvegarde', 'bg-lavande'],
                                    ['prod', 'bg-bleu text-white'],
                                ],
                            ]
                            as $trajet => $etapes)
                            <ol
                                aria-label="{{ $trajet }}"
                                class="flex flex-col items-start gap-1 text-[13px] font-semibold sm:flex-row sm:flex-wrap sm:items-center sm:gap-2 sm:text-base"
                            >
                                @foreach ($etapes as [$etape, $couleur])
                                    <li class="flex flex-col items-start gap-1 sm:flex-row sm:items-center sm:gap-2">
                                        <span class="{{ $couleur }} rounded-xl border-2 border-encre px-2.5 py-1.5 shadow-autocollant sm:px-3">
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
                    <p class="text-[17px] leading-relaxed text-ardoise">
                        Une messagerie dans le style de Discord : texte, voix, vidéo et messages privés chiffrés de bout en
                        bout, sur ordinateur, web et Android. Projet d'équipe de 6, où j'ai porté une bonne partie de l'infra :
                        les déploiements sur les serveurs et l'automatisation de la CI et du CD.
                    </p>
                    <ul aria-label="Technologies" class="flex flex-wrap gap-2">
                        @foreach (['Docker Compose', 'GitHub Actions', 'Trivy', 'Nginx', 'Cloudflare Tunnel', 'PostgreSQL', 'Redis', 'Sentry', 'LiveKit'] as $techno)
                            <li class="rounded-lg bg-ciel px-3 py-1.5 text-[13px] font-medium">{{ $techno }}</li>
                        @endforeach
                    </ul>
                    <a
                        href="{{ route('projets.show', 'chatvardage') }}"
                        class="mt-auto self-start pt-2 font-semibold text-lien hover:underline"
                    >
                        Voir le projet en détail →
                    </a>
                </div>
            </article>

            <div class="flex flex-[1_1_340px] flex-col gap-4">
                <h3 class="font-titre text-[22px] font-extrabold">Ce que j'ai monté</h3>
                @foreach ([
                        ['Déploiement continu', 'Chaque PR fusionnée part en dev. La fusion vers main part en prod, avec une sauvegarde d\'abord.', 'bg-menthe'],
                        ['Runners auto-hébergés', 'La CI de 10 dépôts roule sur notre VPS OVH plutôt que sur des minutes payantes.', 'bg-azur'],
                        ['Sécurité', 'Images scannées par Trivy. En prod, 3 ports ouverts. En dev, aucun, grâce à un tunnel.', 'bg-lavande'],
                        ['8 services, 1 commande', 'PostgreSQL, Redis, 4 services, passerelle et tableau de bord, avec sauvegarde chaque nuit à 2 h.', 'bg-surface'],
                    ]
                    as [$titre, $texte, $couleur])
                    <div class="{{ $couleur }} flex flex-col gap-1 rounded-2xl border-2 border-encre p-[18px]">
                        <h4 class="text-base font-semibold">{{ $titre }}</h4>
                        <p class="text-sm leading-normal">{{ $texte }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="projets" aria-labelledby="titre-projets" class="flex scroll-mt-6 flex-col gap-7 pb-24">
        <div class="flex flex-wrap items-baseline gap-4">
            <h2 id="titre-projets" class="font-titre text-4xl font-extrabold sm:text-[44px]">Le reste du tiroir</h2>
            <span class="font-main text-[26px] text-lien" aria-hidden="true">(polyvalente, je disais)</span>
        </div>

        <div class="grid grid-cols-[repeat(auto-fill,minmax(260px,1fr))] gap-5">
            @foreach (config('projets') as $projet)
                @unless ($projet['vedette'] ?? false)
                    <x-carte-projet :projet="$projet" />
                @endunless
            @endforeach
        </div>
    </section>
</x-layouts.site>
