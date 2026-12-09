<?php

namespace App\Support;

use Illuminate\Support\Arr;

class Catalogue
{
    /**
     * @return list<array<string, mixed>>
     */
    public function tous(): array
    {
        return array_values(array_map(
            fn (mixed $projet): array => $this->completer(is_array($projet) ? $projet : []),
            config()->array('projets'),
        ));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function trouver(string $slug): ?array
    {
        return Arr::first($this->tous(), fn (array $projet): bool => $projet['slug'] === $slug);
    }

    /**
     * @param  array<mixed>  $projet
     * @return array<string, mixed>
     */
    private function completer(array $projet): array
    {
        $slug = Arr::string($projet, 'slug');
        $texte = trans("projets.$slug");
        $texte = is_array($texte) ? $texte : [];
        $legendes = Arr::array($texte, 'legendes');

        return [
            'nom' => Arr::string($texte, 'nom'),
            'etiquette' => Arr::string($texte, 'etiquette'),
            'accroche' => Arr::string($texte, 'accroche'),
            'contexte' => Arr::array($texte, 'contexte', []),
            'description' => Arr::array($texte, 'description', []),
            'fonctionnalites' => Arr::array($texte, 'fonctionnalites', []),
            'defis' => Arr::array($texte, 'defis', []),
            'slug' => $slug,
            'vedette' => Arr::boolean($projet, 'vedette', false),
            'couleur' => Arr::string($projet, 'couleur'),
            'video' => is_string($projet['video'] ?? null) ? $projet['video'] : null,
            'technos' => Arr::array($projet, 'technos'),
            'liens' => array_map(
                fn (mixed $lien): array => [
                    __('site.liens.'.Arr::string(Arr::wrap($lien), 0)),
                    Arr::string(Arr::wrap($lien), 1),
                ],
                Arr::array($projet, 'liens'),
            ),
            'captures' => array_map(
                fn (mixed $image): array => [
                    'image' => $image,
                    'legende' => is_string($image) ? ($legendes[$image] ?? '') : '',
                ],
                Arr::array($projet, 'captures'),
            ),
        ];
    }
}
