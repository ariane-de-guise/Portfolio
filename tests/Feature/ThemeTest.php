<?php

namespace Tests\Feature;

use Tests\TestCase;

class ThemeTest extends TestCase
{
    public function test_chaque_page_choisit_son_theme_avant_l_affichage(): void
    {
        foreach ([route('accueil'), route('a-propos'), route('projets.show', 'le-damier')] as $adresse) {
            $this->get($adresse)
                ->assertOk()
                ->assertSee("matchMedia('(prefers-color-scheme: dark)')", false)
                ->assertSee('<meta name="theme-color" content="#0b1322" media="(prefers-color-scheme: dark)">', false)
                ->assertSee('data-theme-bascule', false)
                ->assertSee('aria-label="Passer au thème sombre"', false);
        }
    }
}
