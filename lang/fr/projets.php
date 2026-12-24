<?php

return [
    'chatvardage' => [
        'nom' => 'Chatvardage',
        'etiquette' => 'Infra · CI/CD',
        'accroche' => 'Une messagerie façon Discord sur ordinateur, web et Android, livrée en production par une CI/CD complète.',
        'contexte' => [
            'Cours' => '420-5A6-ST · Développement multiplateforme',
            'Session' => 'Automne 2026',
            'Équipe' => '6 personnes',
            'Mon rôle' => 'Déploiements et CI/CD',
        ],
        'description' => [
            "Chatvardage, c'est une messagerie dans le style de Discord : salons, messages privés et groupes chiffrés de bout en bout, voix, vidéo et partage d'écran. Les clients de bureau, web et Android parlent tous à la même API, découpée en plusieurs services.",
            "J'ai porté une bonne partie du dépôt Infra, qui orchestre les 8 applications : environ 329 des 720 commits de ce dépôt. Je me suis surtout occupée des déploiements sur les serveurs et de l'automatisation de la CI et du CD, de la coordination des versions de tous les dépôts, des alertes Sentry et de la livraison en production. Côté code, j'ai aussi fait le chiffrement des messages privés et des groupes.",
            "J'ai pris la plus grosse part des décisions d'infra et de déploiement, et réglé les problèmes au fil du projet. Quand l'équipe a manqué de quota sur GitHub Actions, j'ai déplacé la CI des 10 dépôts sur nos propres runners, sans bloquer le travail des autres.",
        ],
        'fonctionnalites' => [
            'Clients de bureau (Electron), web et Android (Expo) branchés sur la même API.',
            'Salons, messages privés et groupes chiffrés de bout en bout.',
            "Salons vocaux, caméra et partage d'écran avec LiveKit.",
            'Notifications push sur Android, réactions, réponses, signalements et blocages.',
            "Tableau de bord d'administration (AdminJS).",
            'Observabilité Sentry dans les huit applications.',
        ],
        'defis' => [
            [
                'Un CD par images',
                'Une PR fusionnée dans develop part sur le VPS de dev, develop → main part en production. Les images sont analysées par Trivy (une vulnérabilité critique bloque tout), déployées par digest, avec sauvegarde, health check et retour arrière.',
            ],
            [
                'Vérifier le temps réel',
                "Après chaque déploiement, le CD interroge l'API en HTTPS et ouvre une vraie WebSocket, pour s'assurer que le temps réel traverse bien le proxy.",
            ],
            [
                'Plus de quota ? Pas de panique',
                "À court de minutes GitHub Actions, j'ai monté nos propres runners : isolés de la production, et activables dépôt par dépôt avec une simple variable.",
            ],
            [
                'Un premier démarrage sans préparation',
                'Au premier docker compose up, 15 secrets aléatoires sont générés, et chaque conteneur ne reçoit que ses propres variables.',
            ],
        ],
        'legendes' => [
            'chatvardage.webp' => 'La même conversation privée sur ordinateur et sur Android, synchronisée en temps réel.',
            'chatvardage-installer.webp' => "Le site de téléchargement détecte Android et propose l'APK, à côté de la connexion du client de bureau.",
            'chatvardage-notification.webp' => "L'app mobile en arrière-plan reçoit la notification d'un message envoyé depuis l'ordinateur.",
            'chatvardage-builds.webp' => 'Un tag du Frontend déclenche le lint, les tests et les builds Electron pour Linux, Windows et macOS.',
            'chatvardage-ci.webp' => 'Les dix dépôts passent leur CI sur le tag exact de la remise.',
            'chatvardage-certificats.webp' => "Certificats Let's Encrypt vérifiés pour les quatre noms de domaine.",
            'chatvardage-sauvegardes.webp' => "La sauvegarde de 2 h : une tâche planifiée produit un dump par service, lisible par l'opératrice seulement.",
        ],
    ],
    'pokeledger' => [
        'nom' => 'PokeLedger',
        'etiquette' => 'Android · microservices',
        'accroche' => 'Une app Android pour inventorier sa collection de cartes Pokémon, scanner ses cartes et suivre ses objectifs.',
        'contexte' => [
            'Cours' => '420-5B6-ST · Développement et implantation de projets',
            'Session' => 'Automne 2026',
            'Équipe' => '10 personnes, avec un client',
            'Mon rôle' => 'PO frontend et QA',
        ],
        'description' => [
            "PokeLedger aide les collectionneurs à savoir ce qu'ils ont, ce qui leur manque et ce que vaut leur collection. Une app Android parle à trois services : authentification, API principale et un worker qui synchronise le catalogue des cartes.",
            "Dans une équipe de 10, divisée en une sous-équipe frontend et une backend, j'étais PO du frontend et responsable de la QA. J'ai fait le prototype de scan par reconnaissance de texte, branché l'app sur chaque version du backend, et livré l'APK release aligné sur le serveur de production.",
        ],
        'fonctionnalites' => [
            'Inventaire, doubles et classeurs virtuels (une carte peut être dans plusieurs classeurs).',
            'Catalogue avec recherche par nom, numéro Pokédex ou numéro de collection.',
            'Scan de carte par la caméra et reconnaissance de texte.',
            'Objectifs et wishlist avec progression.',
            'Historique de la collection et import CSV avec aperçu.',
            "Profil, amis et propositions d'échange.",
        ],
        'defis' => [
            [
                'Revue automatique des PR',
                "J'ai écrit l'étape de revue des PR par Claude dans Bitbucket Pipelines : le diff est découpé en parties revues en parallèle, trois à la fois, puis la revue rend un verdict.",
            ],
            [
                "Avancer avant l'API",
                "J'ai d'abord bâti le frontend sur des réponses simulées conformes aux contrats d'API, puis je l'ai branché sur chaque version du backend, de la v0.2.0 à la v0.3.3.",
            ],
            [
                'Une release qui ne triche pas',
                "La session est conservée chiffrée sur l'appareil, l'APK release est signé avec une clé hors dépôt, et les données simulées sont forcées à off en release.",
            ],
        ],
        'legendes' => [
            'pokeledger.webp' => 'Collection, fiche de carte, objectifs et statistiques : quatre écrans de la version de démonstration, avec des données fictives.',
            'pokeledger-1.webp' => "L'inventaire de la collection, regroupé par extension, avec les quantités possédées par finition.",
            'pokeledger-2.webp' => "La fiche d'une carte : sélecteur de finition avec effet holo, rareté, catégorie et exemplaires possédés.",
            'pokeledger-3.webp' => 'Les objectifs de collection, avec leur progression, les cartes manquantes ou acquises et les cartes secrètes suivies à part.',
            'pokeledger-4.webp' => 'Les statistiques : exemplaires, cartes différentes, doubles, répartition par rareté et complétion par extension.',
        ],
    ],
    'gamejam' => [
        'nom' => 'GameJam',
        'etiquette' => 'Temps réel · CI/CD',
        'accroche' => 'Une plateforme de jeux de société privée : le téléviseur affiche le plateau, chaque cellulaire sert de manette.',
        'contexte' => [
            'Cadre' => 'Projet personnel',
            'Période' => 'Décembre 2026',
            'Équipe' => 'Solo, avec Claude Code comme assistant de développement',
            'Mon rôle' => 'Conception, direction du produit, essais et mise en production',
        ],
        'description' => [
            "GameJam réunit 21 jeux de société à jouer au salon : le téléviseur montre l'écran partagé, et chaque joueur garde sur son cellulaire sa main, ses choix et tout ce qui doit rester secret. L'accès se fait sur invitation, avec un compte.",
            "Un serveur Fastify fait autorité sur l'état de chaque partie et pousse à chaque écran sa propre vue par WebSocket. Le client est une seule application Preact, avec un écran pour le téléviseur et un pour le cellulaire. Le tout est livré en production par la même chaîne que ce site : image Docker analysée, publiée sur GHCR et déployée par digest sur le VPS.",
        ],
        'fonctionnalites' => [
            '21 jeux en quatre familles : ambiance, mots, cartes et plateaux.',
            'Le jeu se choisit au téléviseur, à la télécommande : catalogue, fiche, règles écrites et vidéo des règles.',
            'Des formules toutes faites et des réglages par jeu : nombre de manches, durée, rôles de Nuit au Village.',
            'Une manette par jeu, pensée pour tenir sur un écran de cellulaire sans défilement ; elle annonce « À toi ! » et vibre quand vient ton tour.',
            'Chaque partie finit par un pointage : podium, classement et bouton pour rejouer avec les mêmes réglages.',
            'Jumelage du téléviseur par code QR, salles à code de quatre lettres, pseudo au choix pour chaque partie.',
            'Un arbitre IA juge les réponses des jeux de mots, avec repli sur le vote des joueurs.',
            'Applications Android pour le cellulaire et le Fire TV, construites et signées par la CI.',
        ],
        'defis' => [
            [
                'Des règles testées à 100 %',
                'Les règles de chaque jeu sont des fonctions pures côté serveur, où le hasard est injecté. La CI exige une couverture de 100 % sur ce code : 826 tests au moment de la version 1.3.5.',
            ],
            [
                'Chacun son écran',
                "Le serveur calcule pour chaque participant une vue publique et une vue privée. Le téléviseur ne reçoit jamais la main d'un joueur, et le client ne contient aucune règle : il affiche des vues et envoie des coups.",
            ],
            [
                'Des parties jouées de bout en bout',
                "Un banc d'essai Playwright fait jouer chaque jeu jusqu'au classement par des joueurs simulés, sur plusieurs tailles d'écran, et mesure le débordement de la manette à chaque phase.",
            ],
        ],
        'legendes' => [
            'gamejam.webp' => "Une partie de Havre : la carte de l'île au téléviseur, et sur chaque cellulaire la manette du joueur. Données fictives, en local.",
            'gamejam-1.webp' => 'Le catalogue au téléviseur, parcouru à la télécommande, avec le code de la salle et son code QR.',
            'gamejam-2.webp' => "La fiche d'un jeu : aperçu animé, formules, réglages de la partie, règles écrites et vidéo des règles.",
            'gamejam-3.webp' => "Deux manettes pendant une partie de cartes : à gauche, le joueur attend ; à droite, c'est son tour et les cartes jouables ressortent.",
            'gamejam-4.webp' => 'Le podium à la fin de la partie, avec le bouton pour rejouer avec les mêmes réglages.',
            'gamejam-5.webp' => 'Les réglages de Nuit au Village : les rôles de la partie se choisissent au téléviseur.',
        ],
    ],
    'apex' => [
        'nom' => 'Apex',
        'etiquette' => 'Android · Kotlin',
        'accroche' => 'Une app Android pour planifier ses entraînements, suivre ses sorties au GPS et protéger ses données.',
        'contexte' => [
            'Cours' => '420-5C4-ST · Développement mobile avancé',
            'Session' => 'Automne 2026',
            'Équipe' => '3 personnes',
            'Mon rôle' => 'Données, rappels, traduction et accessibilité',
        ],
        'description' => [
            "Apex permet de planifier ses séances et ses exercices, de suivre ses sorties au GPS et de garder ses données à l'abri derrière la biométrie. Le projet s'est construit en trois TP successifs.",
            "J'ai fait les ViewModels, le thème et le mode sombre, la persistance Room et ses migrations, le client de l'API d'exercices, l'écran de création, les rappels de séance, ainsi que la traduction et l'accessibilité. Le GPS, la biométrie et le stockage chiffré sont le travail de mes coéquipières.",
        ],
        'fonctionnalites' => [
            "Planification de séances et d'exercices : liste, filtres, recherche et détail.",
            "Catalogue d'exercices récupéré d'une API REST.",
            'Rappels de séance par notification.',
            'Suivi GPS dans un service au premier plan.',
            'Verrouillage biométrique et stockage chiffré.',
            'Interface en français et en anglais.',
        ],
        'defis' => [
            [
                'Migrer sans rien perdre',
                "J'ai fait évoluer le schéma Room avec des migrations, sans perdre les données déjà enregistrées.",
            ],
            [
                'Des rappels en arrière-plan',
                "J'ai programmé les rappels de séance avec WorkManager, en gérant la demande de permission de notification.",
            ],
            ['Pour tout le monde', "J'ai rendu l'application traduisible et accessible."],
        ],
        'legendes' => [
            'apex.webp' => "Tableau de bord, entraînements, suivi GPS et fiche de séance : quatre écrans d'Apex, avec des séances fictives.",
            'apex-1.webp' => 'Le tableau de bord montre la progression, met en avant la prochaine séance et liste les entraînements favoris.',
            'apex-2.webp' => "La liste des entraînements, avec recherche, filtres par favoris ou type d'activité, et favoris marqués d'un cœur.",
            'apex-3.webp' => "Le suivi GPS d'une sortie à vélo, avec la durée et la distance mises à jour en direct.",
            'apex-4.webp' => "La fiche d'une séance de musculation détaille chaque exercice : séries, répétitions, charge et consignes, tirés d'une API REST.",
        ],
    ],
    'triage-medical' => [
        'nom' => 'Triage médical',
        'etiquette' => 'Laravel · API',
        'accroche' => "Des files d'attente d'urgence priorisées selon les symptômes, avec des accès propres à chaque rôle.",
        'contexte' => [
            'Cours (équipe)' => '420-4B3-ST · Méthodes agiles',
            'Cours (API)' => "420-4B4-ST · Services d'échange de données",
            'Session' => 'Hiver 2026',
            'Équipe' => "5 personnes, puis solo pour l'API",
        ],
        'description' => [
            "Un patient déclare ses symptômes, l'algorithme en déduit les afflictions possibles puis un niveau de priorité, et le patient rejoint la bonne file d'attente. Infirmiers et médecins voient leurs files, le patient consulte son dossier.",
            "Le projet a commencé en équipe de cinq, où j'étais la principale contributrice. J'ai ensuite repris seule le projet pour le séparer en deux applications Laravel : une API REST et une interface web qui l'appelle.",
        ],
        'fonctionnalites' => [
            'Algorithme de priorité : symptômes, puis afflictions, puis niveau de priorité.',
            "Files d'attente infirmier et médecin, avec répartition des patients.",
            'Quatre rôles (administrateur, infirmier, médecin, patient) aux accès séparés.',
            'Dossier médical consultable par le patient.',
            'Administration complète, avec des routes imbriquées.',
            "Interface web séparée, qui consomme l'API.",
        ],
        'defis' => [
            [
                'Deux applications',
                "J'ai séparé le projet en une API REST et une interface qui l'appelle, au lieu d'une seule application.",
            ],
            [
                'Des accès par rôle',
                'Chaque groupe de routes est protégé par Sanctum et des abilities propres au rôle : un patient ne peut pas appeler une route de médecin.',
            ],
            [
                'Des files cohérentes',
                "Les ajouts et retraits dans les files se font dans une transaction, et l'algorithme de priorité est couvert par des tests unitaires.",
            ],
        ],
        'legendes' => [
            'triage-1.webp' => "L'espace infirmier : la file des patients assignés, avec l'heure d'arrivée, l'attente et le bouton de prise en charge.",
            'triage-2.webp' => "La prise en charge d'une patiente : l'infirmier coche ses symptômes, et l'API calcule sa priorité.",
            'triage-3.webp' => "L'espace administrateur : toutes les files d'attente, filtrables par priorité et par file, avec le personnel responsable.",
            'triage-4.webp' => "La réponse JSON de l'API REST, protégée par jeton Sanctum, qui alimente la file de l'infirmier.",
        ],
    ],
    'http-fait-main' => [
        'nom' => 'HTTP fait main',
        'etiquette' => 'C# · sockets',
        'accroche' => 'Un serveur HTTP/1.1 écrit en C# à partir de sockets TCP, sans framework web.',
        'contexte' => ['Cours' => '420-4A4-ST · Programmation réseaux', 'Session' => 'Hiver 2026', 'Équipe' => 'Solo'],
        'description' => [
            "Pas de framework, pas de Kestrel : juste un TcpListener et le protocole HTTP lu octet par octet. Le serveur lit la ligne de requête et les en-têtes jusqu'à la ligne vide, puis le corps selon Content-Length, et répond en JSON ou en HTML.",
            "L'objectif était de comprendre ce que les frameworks font à notre place : codes de statut, redirection après un formulaire, méthodes simulées et requêtes mal formées.",
        ],
        'fonctionnalites' => [
            'Écoute TCP asynchrone, un traitement par client.',
            "Lecture des en-têtes jusqu'à la ligne vide, puis du corps selon Content-Length.",
            'Routes CRUD sur /api/messages, en JSON ou en pages HTML.',
            'Codes 200, 201, 303, 400, 404 et 405.',
            'PUT et DELETE simulés depuis un formulaire HTML.',
            'Client console de test, en plus du navigateur et de netcat.',
        ],
        'defis' => [
            [
                'Le protocole à la main',
                "J'ai implémenté l'analyse de la ligne de requête, des en-têtes et du corps, et le rejet des requêtes mal formées avec un 400.",
            ],
            ['Expliquer son code', "J'ai documenté l'architecture avec la documentation XML de C#."],
        ],
        'legendes' => [
            'http-1.webp' => 'La liste des messages servie en HTML par le serveur fait main, dans un navigateur.',
            'http-2.webp' => 'Des échanges HTTP/1.1 bruts envoyés par socket TCP : 201 Created, 200 OK en JSON, 405 et 404.',
            'http-3.webp' => "Le motif Post/Redirect/Get : le formulaire part en POST, le serveur répond 303 See Other, et le navigateur suit l'en-tête Location.",
        ],
    ],
    'sheet-happens' => [
        'nom' => 'Sheet Happens',
        'etiquette' => 'Laravel · Docker',
        'accroche' => "Des fiches de personnage D&D 5e en ligne : création guidée, calculs automatiques et montée jusqu'au niveau 5.",
        'contexte' => [
            'Cours' => '420-5B6-ST · Développement et implantation de projets',
            'Session' => 'Automne 2026',
            'Équipe' => '6 personnes, avec un client',
            'Durée' => '7 semaines',
            'Mon rôle' => 'PO',
        ],
        'description' => [
            "Sheet Happens remplace la fiche papier de Donjons et Dragons : un assistant guide la création du personnage, puis l'application calcule toutes les valeurs dérivées et suit le personnage jusqu'au niveau 5.",
            "J'étais PO de l'équipe, et aussi la principale contributrice du dépôt : j'ai mis en place la revue automatique des PR dès la première semaine, intégré la connexion, la fiche de personnage, l'inventaire et le lancer de dés, puis fusionné la release 1.0.0 livrée au client.",
        ],
        'fonctionnalites' => [
            'Assistant de création en 6 étapes : race, classe, méthode, caractéristiques, compétences, contexte.',
            'Calcul automatique des modificateurs, de la maîtrise, des jets de sauvegarde et de la CA.',
            "Points de vie, expérience et montée de niveau jusqu'au niveau 5, avec dons.",
            'Inventaire, objets personnalisés et sorts préparés.',
            'Fiche complète téléchargeable en PDF, avec la photo du personnage.',
            'Thème clair ou sombre.',
        ],
        'defis' => [
            [
                'La revue dès le départ',
                "J'ai ajouté une revue automatique des PR dans Bitbucket Pipelines dès la première semaine du projet.",
            ],
            [
                'Un PDF dans un conteneur',
                'Le PDF est produit par un Chrome Headless installé dans le conteneur Docker, avec un volume de cache.',
            ],
            [
                'Pas de fusion sans tests',
                'Les tests unitaires et Feature avec couverture, ainsi que Pint, sont obligatoires avant chaque fusion.',
            ],
        ],
        'legendes' => [
            'sheet-happens-2.webp' => "La fiche d'une haute elfe magicienne : CA, niveau, expérience, caractéristiques, jets de sauvegarde et points de vie.",
            'sheet-happens-1.webp' => "La liste des personnages d'un compte de test : quatre héros sur un maximum de cinq.",
            'sheet-happens-3.webp' => "L'étape 4 de l'assistant de création : on répartit les valeurs standard par glisser-déposer, avec les bonus raciaux affichés.",
            'sheet-happens-4.webp' => 'La montée au niveau 2 : résumé des gains, valeur fixe ou lancer de dé pour les points de vie, et choix de la sous-classe.',
        ],
    ],
    'le-damier' => [
        'nom' => 'Le damier',
        'etiquette' => 'ESP32 · C',
        'accroche' => "Un damier d'escape game sur ESP32, à capteurs magnétiques, piloté par un tableau de bord WebSocket sécurisé.",
        'contexte' => ['Cours' => '420-5B4-ST · Objets connectés', 'Session' => 'Automne 2026', 'Équipe' => 'Solo'],
        'description' => [
            "Le damier est l'énigme finale d'une salle d'évasion sur le thème de la semaine d'examens. Trois énigmes de code (C#, DOM, GCC) donnent les coups à jouer ; des interrupteurs à lame détectent les pions aimantés, et une LED verte ou rouge répond.",
            "L'ESP32 héberge lui-même le tableau de bord du maître du jeu, sur damier.local. Le plateau en direct, l'historique et les commandes passent par une WebSocket dans les deux sens.",
        ],
        'fonctionnalites' => [
            'Plateau 4 × 4 : détection des pions par interrupteurs à lame, avec anti-rebond.',
            'LED verte ou rouge selon la réponse.',
            'Le jeu fonctionne même sans Wi-Fi.',
            "Tableau de bord servi par l'ESP32, trouvé par mDNS.",
            'Plateau en direct, historique, score et chronomètre.',
            'Commandes du maître du jeu : réinitialiser, passer, envoyer un indice, nouvelle partie.',
        ],
        'defis' => [
            [
                'Sécuriser un objet connecté',
                'WPA2 avec PMF, mot de passe et jeton de session de 128 bits tiré du générateur matériel, cookie HttpOnly et SameSite=Strict, blocage après 5 échecs et comparaison en temps constant.',
            ],
            [
                'Pas de détournement de WebSocket',
                "L'en-tête Origin est vérifié, et seule une liste blanche de 4 commandes de taille bornée est acceptée.",
            ],
            [
                'Des en-têtes de sécurité',
                'La page est servie avec une CSP, X-Frame-Options: DENY et nosniff. La limite restante, du HTTP sans TLS, est documentée.',
            ],
            [
                'Du code en composants',
                'Le code est découpé en composants : plateau, LEDs, quiz sans matériel, partie, réseau et tableau de bord.',
            ],
        ],
        'legendes' => [
            'damier-bon-coup.webp' => "Le bon coup est joué : la LED verte s'allume sur le plateau et sur le tableau de bord.",
            'damier-boite.webp' => "La boîte : un plateau de 4 × 4 cases, une LED verte et une LED rouge dans le cadre, et le câble USB qui alimente l'ESP32 caché à l'intérieur.",
            'damier-enonce.webp' => "L'énoncé d'une énigme : un programme à lire pour trouver le coup à jouer.",
            'damier-mauvais-coup.webp' => "Un mauvais coup : après 3 secondes sans mouvement, la LED rouge s'allume.",
            'damier-indice.webp' => "Le maître du jeu envoie un indice depuis le tableau de bord ; l'historique note chaque étape.",
            'damier-interieur.webp' => "À l'intérieur : l'ESP32 sur une breadboard, et un fil de couleur par interrupteur à lame jusqu'à sa broche.",
            'damier-schema.webp' => "Le schéma du montage : l'ESP32-WROVER, les interrupteurs à lame sous les cases foncées et les deux LEDs avec leurs résistances.",
        ],
    ],
    'monet-monet-monet' => [
        'nom' => 'Monet, Monet, Monet',
        'etiquette' => 'Godot · réseau',
        'accroche' => 'Un jeu de cambriolage en ligne à deux joueurs dans le Louvre, avec un hôte qui fait autorité.',
        'contexte' => [
            'Cours' => '420-5A4-ST · Programmation de jeux 3D',
            'Session' => 'Automne 2026',
            'Équipe' => '5 personnes',
            'Mon rôle' => 'Multijoueur, déplacement, caméra, HUD',
        ],
        'description' => [
            "Deux voleurs s'affrontent dans le Louvre pour dérober les œuvres les plus précieuses et sortir avant la fin de la minuterie, en évitant les caméras et les gardes, et en se bousculant pour ralentir l'autre.",
            "J'ai fait 67 des 116 commits : le multijoueur en réseau, le déplacement et la caméra à la troisième personne, les animations, l'intégration du musée, l'interaction avec les œuvres, les niveaux de difficulté, la minuterie, le HUD et les cinématiques.",
        ],
        'fonctionnalites' => [
            'Deux joueurs en réseau, un hôte et un client.',
            'Œuvres à voler, inventaire, dépôt et sortie avant la fin de la minuterie.',
            'Caméras de surveillance et gardes qui patrouillent, voient, poursuivent et capturent.',
            "Pousser l'adversaire pour le ralentir.",
            'Niveaux de difficulté, meilleur score par niveau et mini-carte.',
        ],
        'defis' => [
            [
                'Un hôte qui fait autorité',
                "Les actions importantes sont demandées par RPC : l'hôte vérifie l'auteur et les règles, puis diffuse sa décision aux deux joueurs.",
            ],
            [
                'Contre la triche',
                "L'hôte valide chaque position reçue : un joueur ne peut pas avancer plus vite qu'à la course.",
            ],
            [
                'Les cas réseau',
                "Un joueur en trop ou en retard est refusé, une déconnexion donne la victoire à l'autre, et les deux joueurs partagent la même graine aléatoire.",
            ],
            [
                "Travail d'équipe",
                "Gitflow avec des branches feature/ et des PR revues, et un usage de l'IA journalisé.",
            ],
        ],
        'legendes' => [
            'monet-1.webp' => "Le voleur traverse une salle du musée sous l'œil des caméras de surveillance, avec la minuterie, le butin et la mini-carte à l'écran.",
            'monet-2.webp' => 'Un garde intercepte le voleur, qui reste immobilisé quelques secondes.',
            'monet-3.webp' => "Le menu principal : niveau de risque, hébergement de la partie ou connexion à l'hôte, et tableau des butins.",
            'monet-4.webp' => "La cinématique d'ouverture : les deux voleurs descendent en rappel dans le musée.",
        ],
    ],
    'agent-de-blackjack' => [
        'nom' => 'Agent de blackjack',
        'etiquette' => 'Python · IA',
        'accroche' => 'Un agent Python qui apprend à jouer au blackjack, évalué selon un protocole expérimental reproductible.',
        'contexte' => ['Cours' => '420-5D4-ST · Nouvelles technologies', 'Session' => 'Automne 2026', 'Équipe' => 'Solo'],
        'description' => [
            "L'agent apprend à jouer par renforcement, d'abord par Monte-Carlo puis par Q-learning, et se mesure à un joueur de référence qui s'arrête toujours à 17.",
            "Le plus intéressant n'est pas l'agent, mais la façon de le mesurer : chaque configuration est répétée cinq fois avec des graines fixées, et chaque résultat est traçable jusqu'au code et au modèle qui l'ont produit. Il ne gagne pas toujours, moi non plus.",
        ],
        'fonctionnalites' => [
            'Joueur de référence « Fixed-17 » branché sur le moteur de jeu.',
            'Apprentissage Monte-Carlo puis Q-learning, avec exploration epsilon-greedy.',
            'Variantes : as utilisable, comptage Hi-Lo, epsilon décroissant, exploration dirigée.',
            'Protocole : 5 répétitions par configuration, graines fixées, contrastes calculés.',
            'Sorties traçables : JSONL par séance, empreintes SHA-256 du code, de la configuration et du modèle.',
        ],
        'defis' => [
            [
                'Des expériences reproductibles',
                'Graines dérivées par phase, modèle figé pendant la mesure et empreintes SHA-256 de tout ce qui compte.',
            ],
            [
                'Mesurer honnêtement',
                "Les configurations sont comparées par répétition, avec moyenne et écart-type. Le Q-learning bat le départ Monte-Carlo, mais aucun agent ne bat nettement le joueur qui s'arrête à 17.",
            ],
            ['Tout noter', 'Chaque décision, commande et preuve est consignée dans un journal.'],
        ],
        'legendes' => [
            'blackjack.webp' => "Taux de victoire de quatre configurations selon le nombre de mains d'entraînement : autour de 40 %.",
        ],
    ],
];
