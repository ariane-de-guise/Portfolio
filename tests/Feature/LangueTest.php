<?php

namespace Tests\Feature;

use Tests\TestCase;

class LangueTest extends TestCase
{
    public function test_le_francais_est_la_langue_par_defaut(): void
    {
        $this->get(route('accueil'))
            ->assertSee('<html lang="fr-CA">', false)
            ->assertSee('href="'.route('langue', 'en').'"', false)
            ->assertSee('aria-label="Read in English"', false);
    }

    public function test_la_langue_du_navigateur_est_respectee(): void
    {
        $this->withHeader('Accept-Language', 'en-US,en;q=0.9,fr;q=0.5')
            ->get(route('accueil'))
            ->assertSee('<html lang="en-CA">', false)
            ->assertSee('href="'.route('langue', 'fr').'"', false)
            ->assertHeader('Vary');

        $this->withHeader('Accept-Language', 'de-DE,de;q=0.9')
            ->get(route('accueil'))
            ->assertSee('<html lang="fr-CA">', false);
    }

    public function test_le_choix_enregistre_l_emporte_sur_le_navigateur(): void
    {
        $this->withHeader('Accept-Language', 'en-US')
            ->withUnencryptedCookie('langue', 'fr')
            ->get(route('accueil'))
            ->assertSee('<html lang="fr-CA">', false);

        $this->withHeader('Accept-Language', 'en-US')
            ->withUnencryptedCookie('langue', 'xx')
            ->get(route('accueil'))
            ->assertSee('<html lang="en-CA">', false);
    }

    public function test_le_bouton_enregistre_la_langue_et_revient_a_la_page(): void
    {
        $page = route('projets.show', 'le-damier');

        $this->withHeader('Referer', $page)
            ->get(route('langue', 'en'))
            ->assertRedirect($page)
            ->assertPlainCookie('langue', 'en');
    }

    public function test_le_bouton_ne_redirige_pas_hors_du_site(): void
    {
        $this->withHeader('Referer', 'https://exemple.test/ailleurs')
            ->get(route('langue', 'fr'))
            ->assertRedirect(route('accueil'))
            ->assertPlainCookie('langue', 'fr');
    }

    public function test_la_page_404_suit_la_langue_du_visiteur(): void
    {
        $this->withUnencryptedCookie('langue', 'en')
            ->get('/nulle-part')
            ->assertNotFound()
            ->assertSee('<html lang="en-CA">', false)
            ->assertSee('Page not found');

        $this->withHeader('Accept-Language', 'en-US')
            ->withUnencryptedCookie('langue', 'fr')
            ->get('/nulle-part')
            ->assertSee('Page introuvable');
    }

    public function test_une_langue_inconnue_donne_404(): void
    {
        $this->get('/langue/de')->assertNotFound();
    }

    public function test_les_traductions_ont_les_memes_cles(): void
    {
        foreach (['site', 'projets'] as $fichier) {
            $francais = require lang_path("fr/$fichier.php");
            $anglais = require lang_path("en/$fichier.php");
            $this->assertIsArray($francais);
            $this->assertIsArray($anglais);

            $this->assertSame($this->structure($francais), $this->structure($anglais), "Clés différentes dans $fichier.php");
        }
    }

    /**
     * @param  array<mixed>  $tableau
     * @return array<mixed>
     */
    private function structure(array $tableau, bool $cles = true): array
    {
        $resultat = [];
        foreach ($tableau as $cle => $valeur) {
            $resultat[$cles ? $cle : count($resultat)] = is_array($valeur)
                ? $this->structure($valeur, $cle !== 'contexte' && $cle !== 'trajets')
                : gettype($valeur);
        }

        return $resultat;
    }
}
