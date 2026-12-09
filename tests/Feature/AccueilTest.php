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
            ->assertSee("Salut, moi c'est Ariane. Je m'auto-motive à tout automatiser.", false)
            ->assertSeeInOrder(['en route vers le DevOps', 'stage : 31 mars au 25 mai 2027']);
    }

    public function test_chatvardage_est_en_vedette(): void
    {
        $this->get(route('accueil'))
            ->assertSee('id="chatvardage"', false)
            ->assertSeeInOrder(['PR fusionnée', 'CI + Trivy', 'dev', 'fusion vers main', 'sauvegarde', 'prod'])
            ->assertSeeInOrder(['Déploiement continu', 'Runners auto-hébergés', 'Sécurité', '8 services, 1 commande']);
    }

    public function test_le_courriel_de_contact_est_present(): void
    {
        $this->get(route('accueil'))->assertSee('href="mailto:ariane@adegiz.com"', false);
    }
}
