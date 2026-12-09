<?php

return [
    'html_lang' => 'en-CA',
    'titre' => 'adegiz',
    'description' => 'Versatile developer on the road to DevOps. Chatvardage, infra, CI/CD and the rest of the drawer.',
    'logo' => 'adegiz, for Ariane De Guise',

    'nav' => [
        'projets' => 'Projects',
        'a_propos' => 'About',
        'theme_sombre' => 'Switch to dark theme',
        'theme_clair' => 'Switch to light theme',
        'autre_langue' => 'fr',
        'autre_langue_libelle' => 'FR',
        'autre_langue_aria' => 'Lire en français',
    ],

    'contact' => [
        'titre' => 'Talk infra?',
        'sous_titre' => 'I answer faster than a health check.',
    ],

    'accueil' => [
        'pastilles' => ['on the road to DevOps', 'internship: March 31 to May 25, 2027', 'Montréal, Québec'],
        'titre' => 'From PR to prod, without a single click.',
        'intro' => 'Web, mobile, Laravel, C#, ESP32: I like to try everything. But what really lights me up is infra: making code test, build and deploy itself, no drama.',
        'psst' => 'psst: this site runs on my own VPS',
        'chatvardage_note' => '← the big one',
        'chatvardage_image' => 'Chatvardage on desktop and Android: the same private conversation, synced in real time',
        'trajet' => "a commit's journey",
        'trajets' => [
            'To dev' => ['merged PR', 'CI + Trivy', 'dev'],
            'To prod' => ['merge into main', 'backup', 'prod'],
        ],
        'chatvardage_texte' => 'A Discord-style messaging app: text, voice, video and end-to-end encrypted private messages, on desktop, web and Android. A team project of 6, where I carried a good part of the infra: server deployments and CI/CD automation.',
        'technologies' => 'Technologies',
        'voir_detail' => 'See the project in detail →',
        'monte_titre' => 'What I set up',
        'monte' => [
            ['Continuous deployment', 'Every merged PR ships to dev. A merge into main ships to prod, with a backup first.'],
            ['Self-hosted runners', 'CI for 10 repositories runs on our OVH VPS instead of paid minutes.'],
            ['Security', 'Images scanned by Trivy. In prod, 3 open ports. In dev, none, thanks to a tunnel.'],
            ['8 services, 1 command', 'PostgreSQL, Redis, 4 services, a gateway and a dashboard, with a backup every night at 2 a.m.'],
        ],
        'projets_titre' => 'The rest of the drawer',
        'projets_note' => '(versatile, like I said)',
    ],

    'projet' => [
        'tous' => '← All projects',
        'voir' => 'See the project →',
        'description' => 'The project',
        'fonctionnalites' => 'What it does',
        'technos' => 'Under the hood',
        'defis' => 'What I took away',
        'defis_note' => 'the interesting bits',
        'video' => 'On video',
        'video_libelle' => ':nom demo video',
        'video_lien' => 'Download the video',
        'captures' => 'In pictures',
        'agrandir' => 'Enlarge the image',
        'image_agrandie' => 'Enlarged image',
        'fermer' => 'Close',
    ],

    'liens' => [
        'code' => 'Code on GitHub',
        'depots' => 'Repositories on GitHub',
        'version_api' => 'API version',
        'version_equipe' => 'Team version',
    ],

    'erreur' => [
        'titre' => 'Page not found',
        'texte' => 'This page got lost at the back of the drawer. It may have moved, or it never existed.',
        'retour' => '← Back to home',
    ],

    'a_propos' => [
        'titre' => 'About',
        'description' => 'Ariane De Guise, computer science student at Cégep Saint-Jean-sur-Richelieu, versatile and on the road to DevOps.',
        'pastilles' => ['on the road to DevOps', 'internship: March 31 to May 25, 2027'],
        'alias' => 'Ariane De Guise, a.k.a.',
        'paragraphes' => [
            "I'm a computer science student at Cégep Saint-Jean-sur-Richelieu. In a few terms, I've worked on the web with Laravel, mobile with Kotlin, cross-platform with a desktop, web and Android app backed by several services, C# all the way down to sockets, the ESP32, Godot and even reinforcement learning. I like to learn a technology by building something real with it.",
            "What lights me up most, though, is everything around the code: CI that catches the bug before review, the image scanned before it's published, the deployment that runs itself and knows how to roll back. On Chatvardage, I carried a good part of the Infra repository, mostly server deployments and CI/CD automation. I made most of the infra and deployment decisions, and fixed the hiccups along the way. When we ran out of GitHub Actions quota, I moved the CI of our 10 repositories to our own runners. That's when I knew I wanted to head toward DevOps.",
            "I'm looking for an internship from March 31 to May 25, 2027, ideally in DevOps or infrastructure.",
        ],
        'slogan' => "Fewer clicks, more commits: that's my kind of internship.",
        'site_titre' => 'How this site runs',
        'site' => [
            'Laravel 13 in a FrankenPHP image, rootless.',
            'Every PR goes through Pint, Larastan at max level, the tests and a review by Claude.',
            'The image is scanned by Trivy, then published to GHCR.',
            'A merge into main deploys it to my OVH VPS, by digest, with a rollback if it does not respond.',
            "In front: Cloudflare, Nginx and Let's Encrypt.",
            'The site is in French and English, light or dark, depending on your browser.',
        ],
        'code_site' => 'The site’s code ↗',
        'liens_titre' => 'Where to find me',
        'courriel' => 'Email',
    ],
];
