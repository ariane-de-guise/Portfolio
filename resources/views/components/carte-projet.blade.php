@props(['projet'])

<a
    href="{{ route('projets.show', $projet['slug']) }}"
    class="group flex flex-col rounded-2xl border-2 border-encre bg-surface text-encre no-underline shadow-petite transition hover:-translate-y-1 hover:shadow-carte focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-encre"
>
    <div class="flex flex-1 flex-col gap-2 p-[22px]">
        <span class="{{ $projet['couleur'] }} self-start rounded-md px-2.5 py-0.5 text-xs font-semibold">
            {{ $projet['etiquette'] }}
        </span>
        <h3 class="font-titre text-[22px] font-extrabold">{{ $projet['nom'] }}</h3>
        <p class="text-sm leading-normal text-ardoise">{{ $projet['accroche'] }}</p>
        <span class="mt-auto pt-2 text-sm font-semibold text-lien group-hover:underline">{{ __('site.projet.voir') }}</span>
    </div>
</a>
