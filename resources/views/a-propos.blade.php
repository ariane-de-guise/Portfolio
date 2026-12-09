<x-layouts.site
    :contact="false"
    titre="À propos · adegiz"
    description="Ariane De Guise, étudiante en informatique au Cégep Saint-Jean-sur-Richelieu, polyvalente et en route vers le DevOps."
>
    <article class="flex flex-col gap-14 pt-6 pb-24">
        <header class="flex flex-col gap-6">
            <div class="flex flex-wrap gap-3">
                <x-pastille class="-rotate-2 bg-menthe">en route vers le DevOps</x-pastille>
                <x-pastille class="rotate-1 bg-lavande">stage : 31 mars au 25 mai 2027</x-pastille>
            </div>
            <h1 class="font-titre text-[2.75rem] leading-none font-extrabold tracking-[-0.02em] sm:text-7xl">À propos</h1>
        </header>

        <div class="flex flex-wrap gap-10">
            <section aria-labelledby="titre-moi" class="flex min-w-0 flex-[999_1_520px] flex-col gap-4">
                <h2 id="titre-moi" class="font-titre text-3xl font-extrabold">
                    Ariane De Guise, alias
                    <span class="text-bleu">adegiz</span>
                </h2>
                <p class="text-[17px] leading-relaxed text-ardoise">
                    Je suis étudiante en informatique au Cégep Saint-Jean-sur-Richelieu. En quelques sessions, j'ai touché au
                    web avec Laravel, au mobile avec Kotlin, au multiplateforme avec une app sur ordinateur, web et Android
                    branchée sur plusieurs services, au C# jusqu'aux sockets, à l'ESP32, à Godot et même à l'apprentissage par
                    renforcement. J'aime apprendre une techno en construisant quelque chose de vrai avec.
                </p>
                <p class="text-[17px] leading-relaxed text-ardoise">
                    Ce qui m'allume le plus, par contre, c'est ce qui se passe autour du code : la CI qui attrape le bogue avant
                    la revue, l'image scannée avant d'être publiée, le déploiement qui se fait tout seul et qui sait revenir en
                    arrière. Sur Chatvardage, j'ai porté une bonne partie du dépôt Infra, surtout les déploiements sur les
                    serveurs et l'automatisation de la CI et du CD. J'ai pris la plus grosse part des décisions d'infra et
                    de déploiement, et réglé les pépins en cours de route. Quand on a manqué de quota sur GitHub Actions,
                    j'ai déplacé la CI de nos 10 dépôts sur nos propres runners. C'est là que j'ai su que je voulais m'en
                    aller vers le DevOps.
                </p>
                <p class="text-[17px] leading-relaxed text-ardoise">
                    Je cherche un stage du 31 mars au 25 mai 2027, idéalement en DevOps ou en infrastructure.
                </p>
                <p class="-rotate-1 self-start font-main text-3xl text-lien">Moins de clics, plus de commits : c'est mon genre de stage.</p>
            </section>

            <aside aria-labelledby="titre-site" class="flex flex-[1_1_300px] flex-col gap-4 self-start rounded-2xl border-2 border-encre bg-surface p-6 shadow-petite">
                <h2 id="titre-site" class="font-titre text-[22px] font-extrabold">Comment ce site roule</h2>
                <ul class="flex flex-col gap-2 text-sm leading-normal text-ardoise">
                    @foreach ([
                            'Laravel 13 dans une image FrankenPHP, sans root.',
                            'Chaque PR passe Pint, Larastan au niveau max, les tests et une revue de Claude.',
                            'L\'image est scannée par Trivy, puis publiée sur GHCR.',
                            'Une fusion dans main la déploie sur mon VPS OVH, par digest, avec retour arrière si elle ne répond pas.',
                            'Devant : Cloudflare, Nginx et Let\'s Encrypt.',
                        ]
                        as $ligne)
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
                    Le code du site ↗
                </a>
            </aside>
        </div>

        <section aria-labelledby="titre-liens" class="flex flex-col gap-6">
            <h2 id="titre-liens" class="font-titre text-3xl font-extrabold">Où me trouver</h2>
            <ul class="grid grid-cols-[repeat(auto-fill,minmax(240px,1fr))] gap-5">
                @foreach ([
                        ['Courriel', 'ariane@adegiz.com', 'mailto:ariane@adegiz.com', 'bg-surface'],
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
