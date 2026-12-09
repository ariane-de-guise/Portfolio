<?php

namespace Tests\Feature;

use Tests\TestCase;

class AccueilTest extends TestCase
{
    public function test_la_page_d_accueil_repond(): void
    {
        $this->get(route('accueil'))->assertOk();
    }

    public function test_l_en_tete_presente_ariane(): void
    {
        $this->get(route('accueil'))
            ->assertSee('<html lang="fr-CA">', false)
            ->assertSee('<title>Ariane De Guise · adegiz</title>', false)
            ->assertSee('aria-label="adegiz, pour Ariane De Guise"', false)
            ->assertSee('De la PR à la prod, sans un clic.', false)
            ->assertSeeInOrder(['en route vers le DevOps', 'stage : 31 mars au 25 mai 2027', 'Montréal, Québec']);
    }

    public function test_chatvardage_est_en_vedette(): void
    {
        $this->get(route('accueil'))
            ->assertSee('id="chatvardage"', false)
            ->assertSee('images/projets/chatvardage.webp', false)
            ->assertSeeInOrder(['PR fusionnée', 'CI + Trivy', 'dev', 'fusion vers main', 'sauvegarde', 'prod'])
            ->assertSeeInOrder(['Déploiement continu', 'Runners auto-hébergés', 'Sécurité', '8 services, 1 commande'])
            ->assertSee('href="'.route('projets.show', 'chatvardage').'"', false);
    }

    public function test_la_grille_mene_a_chaque_autre_projet(): void
    {
        $reponse = $this->get(route('accueil'))->assertSee('id="projets"', false);

        $projets = config()->array('projets');
        $this->assertNotEmpty($projets);

        foreach (array_keys($projets) as $index) {
            if (config("projets.$index.vedette") === true) {
                continue;
            }

            $reponse
                ->assertSee(config()->string("projets.$index.nom"))
                ->assertSee('href="'.route('projets.show', config()->string("projets.$index.slug")).'"', false);
        }
    }

    public function test_le_contact_donne_courriel_github_et_linkedin(): void
    {
        $this->get(route('accueil'))
            ->assertSee('id="contact"', false)
            ->assertSee('href="'.route('a-propos').'"', false)
            ->assertSee('href="'.route('accueil').'#projets"', false)
            ->assertSee('href="mailto:ariane@adegiz.com"', false)
            ->assertSee('href="https://github.com/ariane-de-guise"', false)
            ->assertSee('href="https://www.linkedin.com/in/ariane-de-guise-a52237455/"', false);
    }
}
