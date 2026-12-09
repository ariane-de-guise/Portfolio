<?php

return [
    'html_lang' => 'fr-CA',
    'titre' => 'adegiz',
    'description' => 'Développeuse polyvalente en route vers le DevOps. Chatvardage, infra, CI/CD et le reste du tiroir.',
    'logo' => 'adegiz, pour Ariane De Guise',

    'nav' => [
        'projets' => 'Projets',
        'a_propos' => 'À propos',
        'theme_sombre' => 'Passer au thème sombre',
        'theme_clair' => 'Passer au thème clair',
        'autre_langue' => 'en',
        'autre_langue_libelle' => 'EN',
        'autre_langue_aria' => 'Read in English',
    ],

    'contact' => [
        'titre' => 'On jase infra ?',
        'sous_titre' => "Je réponds plus vite qu'un health check.",
    ],

    'accueil' => [
        'pastilles' => ['en route vers le DevOps', 'stage : 31 mars au 25 mai 2027', 'Montréal, Québec'],
        'titre' => 'De la PR à la prod, sans un clic.',
        'intro' => "Web, mobile, Laravel, C#, ESP32 : j'aime toucher à tout. Mais ce qui m'allume le plus, c'est l'infra : faire en sorte que le code se teste, se construit et se déploie tout seul, sans drame.",
        'psst' => 'psst : ce site roule sur mon propre VPS',
        'chatvardage_note' => '← le gros morceau',
        'chatvardage_image' => 'Chatvardage sur ordinateur et sur Android : la même conversation privée, synchronisée en temps réel',
        'trajet' => "le trajet d'un commit",
        'trajets' => [
            'Vers dev' => ['PR fusionnée', 'CI + Trivy', 'dev'],
            'Vers prod' => ['fusion vers main', 'sauvegarde', 'prod'],
        ],
        'chatvardage_texte' => "Une messagerie dans le style de Discord : texte, voix, vidéo et messages privés chiffrés de bout en bout, sur ordinateur, web et Android. Projet d'équipe de 6, où j'ai porté une bonne partie de l'infra : les déploiements sur les serveurs et l'automatisation de la CI et du CD.",
        'technologies' => 'Technologies',
        'voir_detail' => 'Voir le projet en détail →',
        'monte_titre' => "Ce que j'ai monté",
        'monte' => [
            ['Déploiement continu', "Chaque PR fusionnée part en dev. La fusion vers main part en prod, avec une sauvegarde d'abord."],
            ['Runners auto-hébergés', 'La CI de 10 dépôts roule sur notre VPS OVH plutôt que sur des minutes payantes.'],
            ['Sécurité', 'Images scannées par Trivy. En prod, 3 ports ouverts. En dev, aucun, grâce à un tunnel.'],
            ['8 services, 1 commande', 'PostgreSQL, Redis, 4 services, passerelle et tableau de bord, avec sauvegarde chaque nuit à 2 h.'],
        ],
        'projets_titre' => 'Le reste du tiroir',
        'projets_note' => '(polyvalente, je disais)',
    ],

    'projet' => [
        'tous' => '← Tous les projets',
        'voir' => 'Voir le projet →',
        'description' => 'Le projet',
        'fonctionnalites' => 'Ce que ça fait',
        'technos' => 'Sous le capot',
        'defis' => "Ce que j'en retiens",
        'defis_note' => 'les bouts intéressants',
        'video' => 'En vidéo',
        'video_libelle' => 'Vidéo de présentation de :nom',
        'video_lien' => 'Télécharger la vidéo',
        'captures' => 'En images',
        'agrandir' => "Agrandir l'image",
        'image_agrandie' => 'Image agrandie',
        'fermer' => 'Fermer',
    ],

    'liens' => [
        'code' => 'Code sur GitHub',
        'depots' => 'Dépôts sur GitHub',
        'version_api' => 'Version avec API',
        'version_equipe' => "Version d'équipe",
    ],

    'erreur' => [
        'titre' => 'Page introuvable',
        'texte' => "Cette page s'est perdue au fond du tiroir. Elle a peut-être changé d'adresse, ou n'a jamais existé.",
        'retour' => "← Retour à l'accueil",
    ],

    'a_propos' => [
        'titre' => 'À propos',
        'description' => 'Ariane De Guise, étudiante en informatique au Cégep Saint-Jean-sur-Richelieu, polyvalente et en route vers le DevOps.',
        'pastilles' => ['en route vers le DevOps', 'stage : 31 mars au 25 mai 2027'],
        'alias' => 'Ariane De Guise, alias',
        'paragraphes' => [
            "Je suis étudiante en informatique au Cégep Saint-Jean-sur-Richelieu. En quelques sessions, j'ai touché au web avec Laravel, au mobile avec Kotlin, au multiplateforme avec une app sur ordinateur, web et Android branchée sur plusieurs services, au C# jusqu'aux sockets, à l'ESP32, à Godot et même à l'apprentissage par renforcement. J'aime apprendre une techno en construisant quelque chose de vrai avec.",
            "Ce qui m'allume le plus, par contre, c'est ce qui se passe autour du code : la CI qui attrape le bogue avant la revue, l'image scannée avant d'être publiée, le déploiement qui se fait tout seul et qui sait revenir en arrière. Sur Chatvardage, j'ai porté une bonne partie du dépôt Infra, surtout les déploiements sur les serveurs et l'automatisation de la CI et du CD. J'ai pris la plus grosse part des décisions d'infra et de déploiement, et réglé les pépins en cours de route. Quand on a manqué de quota sur GitHub Actions, j'ai déplacé la CI de nos 10 dépôts sur nos propres runners. C'est là que j'ai su que je voulais m'en aller vers le DevOps.",
            'Je cherche un stage du 31 mars au 25 mai 2027, idéalement en DevOps ou en infrastructure.',
        ],
        'slogan' => "Moins de clics, plus de commits : c'est mon genre de stage.",
        'site_titre' => 'Comment ce site roule',
        'site' => [
            'Laravel 13 dans une image FrankenPHP, sans root.',
            'Chaque PR passe Pint, Larastan au niveau max, les tests et une revue de Claude.',
            "L'image est scannée par Trivy, puis publiée sur GHCR.",
            'Une fusion dans main la déploie sur mon VPS OVH, par digest, avec retour arrière si elle ne répond pas.',
            "Devant : Cloudflare, Nginx et Let's Encrypt.",
            'Le site est en français et en anglais, en clair ou en sombre, selon votre navigateur.',
        ],
        'code_site' => 'Le code du site ↗',
        'liens_titre' => 'Où me trouver',
        'courriel' => 'Courriel',
    ],
];
