<nav class="flex flex-wrap items-center justify-between gap-x-6 gap-y-4 py-6 md:py-7">
    <x-logo />

    <div class="order-last flex w-full items-center justify-between gap-6 text-[15px] font-medium md:order-none md:ml-auto md:w-auto md:justify-end">
        <a href="{{ route('projets.show', 'chatvardage') }}" class="text-encre no-underline hover:text-lien">Chatvardage</a>
        <a href="{{ route('accueil') }}#projets" class="text-encre no-underline hover:text-lien">{{ __('site.nav.projets') }}</a>
        <a
            href="{{ route('a-propos') }}"
            class="rounded-xl border-2 border-encre bg-bleu px-4 py-2 font-semibold text-white no-underline shadow-autocollant transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-encre"
        >
            {{ __('site.nav.a_propos') }}
        </a>
    </div>

    <div class="flex items-center gap-3">
        <button
            type="button"
            hidden
            data-theme-bascule
            aria-label="{{ __('site.nav.theme_sombre') }}"
            data-libelle-clair="{{ __('site.nav.theme_clair') }}"
            data-libelle-sombre="{{ __('site.nav.theme_sombre') }}"
            class="grid size-10 cursor-pointer place-items-center rounded-full border-2 border-encre bg-surface text-encre shadow-autocollant transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-encre"
        >
            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 dark:hidden" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" />
            </svg>
            <svg aria-hidden="true" viewBox="0 0 24 24" class="hidden size-5 dark:block" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="4" />
                <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
            </svg>
        </button>
        <a
            href="{{ route('langue', __('site.nav.autre_langue')) }}"
            hreflang="{{ __('site.nav.autre_langue') }}"
            lang="{{ __('site.nav.autre_langue') }}"
            aria-label="{{ __('site.nav.autre_langue_aria') }}"
            class="grid size-10 place-items-center rounded-full border-2 border-encre bg-surface text-sm font-bold text-encre no-underline shadow-autocollant transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-encre"
        >
            {{ __('site.nav.autre_langue_libelle') }}
        </a>
    </div>
</nav>
