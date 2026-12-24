<?php

return [
    'chatvardage' => [
        'nom' => 'Chatvardage',
        'etiquette' => 'Infra · CI/CD',
        'accroche' => 'A Discord-style messaging app for desktop, web and Android, shipped to production through a full CI/CD pipeline.',
        'contexte' => [
            'Course' => '420-5A6-ST · Cross-platform development',
            'Term' => 'Fall 2026',
            'Team' => '6 people',
            'My role' => 'Deployments and CI/CD',
        ],
        'description' => [
            'Chatvardage is a Discord-style messaging app: channels, end-to-end encrypted direct messages and groups, voice, video and screen sharing. The desktop, web and Android clients all talk to the same API, split into several services.',
            'I carried a large part of the Infra repo, which orchestrates the 8 applications: about 329 of its 720 commits. I mostly handled server deployments and CI/CD automation, coordinating versions across every repo, Sentry alerts and shipping to production. On the code side, I also built the encryption for direct messages and groups.',
            "I made most of the infra and deployment decisions, and solved problems as the project went along. When the team ran out of GitHub Actions quota, I moved CI for all 10 repos to our own runners without blocking anyone else's work.",
        ],
        'fonctionnalites' => [
            'Desktop (Electron), web and Android (Expo) clients wired to the same API.',
            'End-to-end encrypted channels, direct messages and groups.',
            'Voice channels, camera and screen sharing with LiveKit.',
            'Android push notifications, reactions, replies, reports and blocking.',
            'Admin dashboard (AdminJS).',
            'Sentry observability across all eight applications.',
        ],
        'defis' => [
            [
                'Image-based CD',
                'A PR merged into develop goes to the dev VPS; develop → main goes to production. Images are scanned by Trivy (a critical vulnerability blocks everything), deployed by digest, with a backup, a health check and rollback.',
            ],
            [
                'Checking real-time',
                'After each deployment, the CD queries the API over HTTPS and opens a real WebSocket, to make sure real-time traffic actually makes it through the proxy.',
            ],
            [
                'Out of quota? No panic',
                'Out of GitHub Actions minutes, I set up our own runners: isolated from production, and enabled repo by repo with a single variable.',
            ],
            [
                'A first start with zero setup',
                'On the first docker compose up, 15 random secrets are generated, and each container only gets its own variables.',
            ],
        ],
        'legendes' => [
            'chatvardage.webp' => 'The same private conversation on desktop and Android, synced in real time.',
            'chatvardage-installer.webp' => 'The download site detects Android and offers the APK, next to the desktop client login.',
            'chatvardage-notification.webp' => 'The mobile app, in the background, gets a notification for a message sent from the desktop.',
            'chatvardage-builds.webp' => 'A Frontend tag triggers linting, tests and Electron builds for Linux, Windows and macOS.',
            'chatvardage-ci.webp' => 'All ten repos pass CI on the exact submission tag.',
            'chatvardage-certificats.webp' => "Verified Let's Encrypt certificates for all four domain names.",
            'chatvardage-sauvegardes.webp' => 'The 2 a.m. backup: a scheduled job produces one dump per service, readable by the operator only.',
        ],
    ],
    'pokeledger' => [
        'nom' => 'PokeLedger',
        'etiquette' => 'Android · microservices',
        'accroche' => 'An Android app to catalogue your Pokémon card collection, scan your cards and track your goals.',
        'contexte' => [
            'Course' => '420-5B6-ST · Project development and deployment',
            'Term' => 'Fall 2026',
            'Team' => '10 people, with a client',
            'My role' => 'Frontend PO and QA',
        ],
        'description' => [
            "PokeLedger helps collectors know what they have, what they're missing and what their collection is worth. An Android app talks to three services: authentication, the main API and a worker that syncs the card catalogue.",
            'On a team of 10, split into a frontend and a backend sub-team, I was the frontend PO and in charge of QA. I built the text-recognition scanning prototype, connected the app to each backend version, and shipped the release APK matched to the production server.',
        ],
        'fonctionnalites' => [
            'Inventory, duplicates and virtual binders (a card can be in several binders).',
            'Catalogue with search by name, Pokédex number or set number.',
            'Card scanning with the camera and text recognition.',
            'Goals and wishlist with progress tracking.',
            'Collection history and CSV import with preview.',
            'Profile, friends and trade offers.',
        ],
        'defis' => [
            [
                'Automated PR review',
                'I wrote the Claude PR review step in Bitbucket Pipelines: the diff is split into parts reviewed in parallel, three at a time, then the review returns a verdict.',
            ],
            [
                'Moving ahead of the API',
                'I first built the frontend on mocked responses matching the API contracts, then connected it to each backend version, from v0.2.0 to v0.3.3.',
            ],
            [
                "A release that doesn't cheat",
                'The session is stored encrypted on the device, the release APK is signed with a key kept out of the repo, and mock data is forced off in release.',
            ],
        ],
        'legendes' => [
            'pokeledger.webp' => 'Collection, card details, goals and stats: four screens from the demo version, with sample data.',
            'pokeledger-1.webp' => 'The collection inventory, grouped by set, with quantities owned per finish.',
            'pokeledger-2.webp' => 'A card page: finish selector with a holo effect, rarity, category and copies owned.',
            'pokeledger-3.webp' => 'Collection goals, with their progress, missing or acquired cards, and secret cards tracked separately.',
            'pokeledger-4.webp' => 'Stats: copies, unique cards, duplicates, rarity breakdown and completion by set.',
        ],
    ],
    'gamejam' => [
        'nom' => 'GameJam',
        'etiquette' => 'Real time · CI/CD',
        'accroche' => 'A private board game platform: the TV shows the board, and every phone is a controller.',
        'contexte' => [
            'Setting' => 'Personal project',
            'Period' => 'December 2026',
            'Team' => 'Solo, with Claude Code as a development assistant',
            'My role' => 'Design, product direction, testing and release',
        ],
        'description' => [
            'GameJam brings together 21 board games for the living room: the TV shows the shared screen, and each player keeps their hand, their choices and anything secret on their phone. Access is by invitation, with an account.',
            'A Fastify server is the authority on the state of every game and pushes each screen its own view over WebSocket. The client is a single Preact app, with one screen for the TV and one for the phone. It ships to production through the same pipeline as this site: a scanned Docker image, published to GHCR and deployed by digest to the VPS.',
        ],
        'fonctionnalites' => [
            '21 games in four families: party, word, card and board games.',
            'The game is picked on the TV, with the remote: catalogue, game page, written rules and a rules video.',
            'Ready-made presets and settings for each game: number of rounds, duration, the roles in Nuit au Village.',
            'One controller per game, designed to fit a phone screen without scrolling; it says “Your turn!” and vibrates when your turn comes.',
            'Every game ends with a scoreboard: podium, ranking and a button to play again with the same settings.',
            'TV pairing by QR code, rooms with a four-letter code, a nickname of your choice for each game.',
            'An AI referee judges answers in the word games, falling back on a player vote.',
            'Android apps for the phone and the Fire TV, built and signed by the CI.',
        ],
        'defis' => [
            [
                'Rules tested at 100%',
                'The rules of every game are pure functions on the server, with randomness injected. The CI requires 100% coverage of that code: 826 tests as of version 1.3.5.',
            ],
            [
                'A screen for everyone',
                "The server computes a public view and a private view for each participant. The TV never receives a player's hand, and the client holds no rules: it renders views and sends moves.",
            ],
            [
                'Games played end to end',
                'A Playwright test bench has simulated players play every game through to the ranking, on several screen sizes, and measures controller overflow at each phase.',
            ],
        ],
        'legendes' => [
            'gamejam.webp' => "A game of Havre: the island map on the TV, and each player's controller on their phone. Fictional data, running locally.",
            'gamejam-1.webp' => 'The catalogue on the TV, browsed with the remote, with the room code and its QR code.',
            'gamejam-2.webp' => 'A game page: animated preview, presets, game settings, written rules and the rules video.',
            'gamejam-3.webp' => 'Two controllers during a card game: on the left, the player waits; on the right, it is their turn and the playable cards stand out.',
            'gamejam-4.webp' => 'The podium at the end of the game, with the button to play again with the same settings.',
            'gamejam-5.webp' => 'The settings of Nuit au Village: the roles of the game are picked on the TV.',
        ],
    ],
    'apex' => [
        'nom' => 'Apex',
        'etiquette' => 'Android · Kotlin',
        'accroche' => 'An Android app to plan your workouts, track your outings with GPS and keep your data safe.',
        'contexte' => [
            'Course' => '420-5C4-ST · Advanced mobile development',
            'Term' => 'Fall 2026',
            'Team' => '3 people',
            'My role' => 'Data, reminders, translation and accessibility',
        ],
        'description' => [
            'Apex lets you plan your sessions and exercises, track your outings with GPS and keep your data safe behind biometrics. The project was built over three successive assignments.',
            "I built the ViewModels, the theme and dark mode, Room persistence and its migrations, the exercise API client, the creation screen, session reminders, as well as translation and accessibility. GPS, biometrics and encrypted storage are my teammates' work.",
        ],
        'fonctionnalites' => [
            'Session and exercise planning: list, filters, search and details.',
            'Exercise catalogue fetched from a REST API.',
            'Session reminders via notifications.',
            'GPS tracking in a foreground service.',
            'Biometric lock and encrypted storage.',
            'Interface in French and English.',
        ],
        'defis' => [
            [
                'Migrating without losing anything',
                'I evolved the Room schema with migrations, without losing any data already saved.',
            ],
            [
                'Background reminders',
                'I scheduled session reminders with WorkManager, handling the notification permission request.',
            ],
            ['For everyone', 'I made the app translatable and accessible.'],
        ],
        'legendes' => [
            'apex.webp' => 'Dashboard, workouts, GPS tracking and session details: four Apex screens, with sample sessions.',
            'apex-1.webp' => 'The dashboard shows progress, highlights the next session and lists favourite workouts.',
            'apex-2.webp' => 'The workout list, with search, filters by favourites or activity type, and favourites marked with a heart.',
            'apex-3.webp' => 'GPS tracking of a bike ride, with duration and distance updated live.',
            'apex-4.webp' => 'A strength session page details each exercise: sets, reps, weight and instructions, pulled from a REST API.',
        ],
    ],
    'triage-medical' => [
        'nom' => 'Medical triage',
        'etiquette' => 'Laravel · API',
        'accroche' => 'Emergency queues prioritized by symptoms, with role-specific access.',
        'contexte' => [
            'Course (team)' => '420-4B3-ST · Agile methods',
            'Course (API)' => '420-4B4-ST · Data exchange services',
            'Term' => 'Winter 2026',
            'Team' => '5 people, then solo for the API',
        ],
        'description' => [
            'A patient reports their symptoms, the algorithm infers possible conditions and then a priority level, and the patient joins the right queue. Nurses and doctors see their queues, and patients can view their own record.',
            'The project started with a team of five, where I was the main contributor. I then took it over on my own to split it into two Laravel applications: a REST API and a web interface that calls it.',
        ],
        'fonctionnalites' => [
            'Priority algorithm: symptoms, then conditions, then priority level.',
            'Nurse and doctor queues, with patient assignment.',
            'Four roles (administrator, nurse, doctor, patient) with separate access.',
            'Medical record viewable by the patient.',
            'Full administration, with nested routes.',
            'Separate web interface that consumes the API.',
        ],
        'defis' => [
            [
                'Two applications',
                'I split the project into a REST API and an interface that calls it, instead of a single application.',
            ],
            [
                'Role-based access',
                "Each route group is protected by Sanctum and role-specific abilities: a patient can't call a doctor route.",
            ],
            [
                'Consistent queues',
                'Adding to and removing from queues happens inside a transaction, and the priority algorithm is covered by unit tests.',
            ],
        ],
        'legendes' => [
            'triage-1.webp' => 'The nurse view: the queue of assigned patients, with arrival time, wait time and the button to take charge.',
            'triage-2.webp' => 'Taking charge of a patient: the nurse checks off her symptoms, and the API calculates her priority.',
            'triage-3.webp' => 'The administrator view: every queue, filterable by priority and by queue, with the staff in charge.',
            'triage-4.webp' => "The REST API's JSON response, protected by a Sanctum token, which feeds the nurse's queue.",
        ],
    ],
    'http-fait-main' => [
        'nom' => 'Handmade HTTP',
        'etiquette' => 'C# · sockets',
        'accroche' => 'An HTTP/1.1 server written in C# from TCP sockets, with no web framework.',
        'contexte' => ['Course' => '420-4A4-ST · Network programming', 'Term' => 'Winter 2026', 'Team' => 'Solo'],
        'description' => [
            'No framework, no Kestrel: just a TcpListener and the HTTP protocol read byte by byte. The server reads the request line and headers up to the blank line, then the body based on Content-Length, and responds with JSON or HTML.',
            'The goal was to understand what frameworks do for us: status codes, redirecting after a form, simulated methods and malformed requests.',
        ],
        'fonctionnalites' => [
            'Asynchronous TCP listening, one handler per client.',
            'Reads headers up to the blank line, then the body based on Content-Length.',
            'CRUD routes on /api/messages, as JSON or HTML pages.',
            'Status codes 200, 201, 303, 400, 404 and 405.',
            'PUT and DELETE simulated from an HTML form.',
            'Console test client, alongside the browser and netcat.',
        ],
        'defis' => [
            [
                'The protocol by hand',
                'I implemented parsing of the request line, headers and body, and rejecting malformed requests with a 400.',
            ],
            ['Explaining my code', 'I documented the architecture with C# XML documentation.'],
        ],
        'legendes' => [
            'http-1.webp' => 'The message list served as HTML by the handmade server, in a browser.',
            'http-2.webp' => 'Raw HTTP/1.1 exchanges sent over a TCP socket: 201 Created, 200 OK with JSON, 405 and 404.',
            'http-3.webp' => 'The Post/Redirect/Get pattern: the form is sent as a POST, the server responds 303 See Other, and the browser follows the Location header.',
        ],
    ],
    'sheet-happens' => [
        'nom' => 'Sheet Happens',
        'etiquette' => 'Laravel · Docker',
        'accroche' => 'Online D&D 5e character sheets: guided creation, automatic calculations and levelling up to level 5.',
        'contexte' => [
            'Course' => '420-5B6-ST · Project development and deployment',
            'Term' => 'Fall 2026',
            'Team' => '6 people, with a client',
            'Duration' => '7 weeks',
            'My role' => 'PO',
        ],
        'description' => [
            'Sheet Happens replaces the paper Dungeons & Dragons character sheet: a wizard guides character creation, then the app calculates every derived value and tracks the character up to level 5.',
            "I was the team's PO, and also the repo's main contributor: I set up automated PR review in the first week, integrated login, the character sheet, the inventory and dice rolling, then merged the 1.0.0 release delivered to the client.",
        ],
        'fonctionnalites' => [
            '6-step creation wizard: race, class, method, ability scores, skills, background.',
            'Automatic calculation of modifiers, proficiency, saving throws and AC.',
            'Hit points, experience and levelling up to level 5, with feats.',
            'Inventory, custom items and prepared spells.',
            'Full character sheet downloadable as a PDF, with the character portrait.',
            'Light or dark theme.',
        ],
        'defis' => [
            [
                'Review from day one',
                'I added automated PR review in Bitbucket Pipelines in the very first week of the project.',
            ],
            [
                'A PDF in a container',
                'The PDF is generated by Headless Chrome installed in the Docker container, with a cache volume.',
            ],
            [
                'No merge without tests',
                'Unit and Feature tests with coverage, plus Pint, are required before every merge.',
            ],
        ],
        'legendes' => [
            'sheet-happens-2.webp' => "A high elf wizard's sheet: AC, level, experience, ability scores, saving throws and hit points.",
            'sheet-happens-1.webp' => "A test account's character list: four heroes out of a maximum of five.",
            'sheet-happens-3.webp' => 'Step 4 of the creation wizard: you assign the standard array by drag and drop, with racial bonuses displayed.',
            'sheet-happens-4.webp' => 'Levelling up to level 2: a summary of gains, fixed value or dice roll for hit points, and subclass choice.',
        ],
    ],
    'le-damier' => [
        'nom' => 'The checkerboard',
        'etiquette' => 'ESP32 · C',
        'accroche' => 'An escape room checkerboard on an ESP32, with magnetic sensors, controlled by a secure WebSocket dashboard.',
        'contexte' => ['Course' => '420-5B4-ST · Connected objects (IoT)', 'Term' => 'Fall 2026', 'Team' => 'Solo'],
        'description' => [
            'The checkerboard is the final puzzle of an escape room themed around exam week. Three code puzzles (C#, DOM, GCC) give the moves to play; reed switches detect the magnetic pieces, and a green or red LED responds.',
            "The ESP32 hosts the game master's dashboard itself, at damier.local. The live board, history and commands all go through a two-way WebSocket.",
        ],
        'fonctionnalites' => [
            '4 × 4 board: pieces detected by reed switches, with debouncing.',
            'Green or red LED depending on the answer.',
            'The game works even without Wi-Fi.',
            'Dashboard served by the ESP32, discovered via mDNS.',
            'Live board, history, score and timer.',
            'Game master commands: reset, skip, send a hint, new game.',
        ],
        'defis' => [
            [
                'Securing a connected device',
                'WPA2 with PMF, a password and a 128-bit session token from the hardware RNG, HttpOnly and SameSite=Strict cookie, lockout after 5 failed attempts and constant-time comparison.',
            ],
            [
                'No WebSocket hijacking',
                'The Origin header is checked, and only an allowlist of 4 size-bounded commands is accepted.',
            ],
            [
                'Security headers',
                'The page is served with a CSP, X-Frame-Options: DENY and nosniff. The remaining limitation, plain HTTP without TLS, is documented.',
            ],
            [
                'Component-based code',
                'The code is split into components: board, LEDs, hardware-free quiz, game, network and dashboard.',
            ],
        ],
        'legendes' => [
            'damier-bon-coup.webp' => 'The right move is played: the green LED lights up on the board and on the dashboard.',
            'damier-boite.webp' => 'The box: a 4 × 4 board, a green LED and a red LED in the frame, and the USB cable powering the ESP32 hidden inside.',
            'damier-enonce.webp' => 'A puzzle prompt: a program to read to find the move to play.',
            'damier-mauvais-coup.webp' => 'A wrong move: after 3 seconds without movement, the red LED lights up.',
            'damier-indice.webp' => 'The game master sends a hint from the dashboard; the history logs every step.',
            'damier-interieur.webp' => 'Inside: the ESP32 on a breadboard, with one coloured wire per reed switch running to its pin.',
            'damier-schema.webp' => 'The wiring diagram: the ESP32-WROVER, the reed switches under the dark squares and the two LEDs with their resistors.',
        ],
    ],
    'monet-monet-monet' => [
        'nom' => 'Monet, Monet, Monet',
        'etiquette' => 'Godot · networking',
        'accroche' => 'A two-player online heist game in the Louvre, with an authoritative host.',
        'contexte' => [
            'Course' => '420-5A4-ST · 3D game programming',
            'Term' => 'Fall 2026',
            'Team' => '5 people',
            'My role' => 'Multiplayer, movement, camera, HUD',
        ],
        'description' => [
            'Two thieves face off in the Louvre to steal the most valuable artworks and get out before the timer runs out, dodging cameras and guards, and shoving each other to slow the other one down.',
            'I made 67 of the 116 commits: networked multiplayer, third-person movement and camera, animations, museum integration, artwork interaction, difficulty levels, the timer, the HUD and the cutscenes.',
        ],
        'fonctionnalites' => [
            'Two networked players, a host and a client.',
            'Artworks to steal, inventory, drop-off and escape before the timer runs out.',
            'Security cameras and guards that patrol, spot, chase and capture.',
            'Push your opponent to slow them down.',
            'Difficulty levels, best score per level and minimap.',
        ],
        'defis' => [
            [
                'An authoritative host',
                'Important actions are requested via RPC: the host checks the sender and the rules, then broadcasts its decision to both players.',
            ],
            [
                'Against cheating',
                "The host validates every position it receives: a player can't move faster than running speed.",
            ],
            [
                'Network edge cases',
                'An extra or late player is refused, a disconnection gives the win to the other player, and both players share the same random seed.',
            ],
            [
                'Teamwork',
                'Gitflow with feature/ branches and reviewed PRs, and logged AI usage.',
            ],
        ],
        'legendes' => [
            'monet-1.webp' => 'The thief crosses a museum room under the eye of security cameras, with the timer, loot and minimap on screen.',
            'monet-2.webp' => 'A guard intercepts the thief, who is frozen for a few seconds.',
            'monet-3.webp' => 'The main menu: risk level, hosting a game or joining the host, and the loot leaderboard.',
            'monet-4.webp' => 'The opening cutscene: the two thieves rappel down into the museum.',
        ],
    ],
    'agent-de-blackjack' => [
        'nom' => 'Blackjack agent',
        'etiquette' => 'Python · AI',
        'accroche' => 'A Python agent that learns to play blackjack, evaluated with a reproducible experimental protocol.',
        'contexte' => ['Course' => '420-5D4-ST · New technologies', 'Term' => 'Fall 2026', 'Team' => 'Solo'],
        'description' => [
            'The agent learns to play through reinforcement learning, first with Monte Carlo and then with Q-learning, and goes up against a baseline player that always stands on 17.',
            "The most interesting part isn't the agent, but how it's measured: each configuration is repeated five times with fixed seeds, and every result can be traced back to the code and model that produced it. It doesn't always win. Neither do I.",
        ],
        'fonctionnalites' => [
            'Baseline “Fixed-17” player plugged into the game engine.',
            'Monte Carlo then Q-learning, with epsilon-greedy exploration.',
            'Variants: usable ace, Hi-Lo counting, decaying epsilon, directed exploration.',
            'Protocol: 5 runs per configuration, fixed seeds, computed contrasts.',
            'Traceable outputs: JSONL per session, SHA-256 hashes of the code, configuration and model.',
        ],
        'defis' => [
            [
                'Reproducible experiments',
                'Seeds derived per phase, model frozen during measurement and SHA-256 hashes of everything that matters.',
            ],
            [
                'Measuring honestly',
                'Configurations are compared run by run, with mean and standard deviation. Q-learning beats the Monte Carlo starting point, but no agent clearly beats the player who stands on 17.',
            ],
            ['Write it all down', 'Every decision, command and piece of evidence is recorded in a log.'],
        ],
        'legendes' => [
            'blackjack.webp' => 'Win rate of four configurations by number of training hands: around 40%.',
        ],
    ],
];
