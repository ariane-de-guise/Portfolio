<x-layouts.site :titre="__('site.erreur.titre')" :contact="false">
    <section class="flex flex-col items-start gap-6 pt-12 pb-24 sm:pt-20">
        <span class="-rotate-3 rounded-2xl border-2 border-encre bg-lavande px-5 py-2 font-titre text-5xl font-extrabold shadow-carte">404</span>
        <h1 class="font-titre text-[2.75rem] leading-none font-extrabold tracking-[-0.02em] sm:text-7xl">
            {{ __('site.erreur.titre') }}
        </h1>
        <p class="max-w-[640px] text-lg leading-relaxed text-ardoise sm:text-xl">{{ __('site.erreur.texte') }}</p>
        <a
            href="{{ route('accueil') }}"
            class="rounded-xl border-2 border-encre bg-bleu px-5 py-3 font-semibold text-white no-underline shadow-autocollant transition hover:-translate-y-0.5"
        >
            {{ __('site.erreur.retour') }}
        </a>
    </section>
</x-layouts.site>
