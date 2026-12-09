<nav class="flex flex-wrap items-center justify-between gap-4 py-7">
    <x-logo />

    <div class="flex flex-wrap items-center gap-6 text-[15px] font-medium">
        <a href="{{ route('projets.show', 'chatvardage') }}" class="text-encre no-underline hover:text-lien">Chatvardage</a>
        <a href="{{ route('accueil') }}#projets" class="text-encre no-underline hover:text-lien">Projets</a>
        <a
            href="{{ route('a-propos') }}"
            class="rounded-xl border-2 border-encre bg-bleu px-4 py-2 font-semibold text-white no-underline shadow-autocollant transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-encre"
        >
            À propos
        </a>
    </div>
</nav>
