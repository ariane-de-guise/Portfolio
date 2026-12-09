<?php

namespace Tests\Feature;

use App\Support\Catalogue;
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

        $projets = app(Catalogue::class)->tous();
        $this->assertNotEmpty($projets);

        foreach ($projets as $projet) {
            $this->assertIsString($projet['nom']);
            $this->assertIsString($projet['slug']);

            if ($projet['vedette'] === true) {
                $reponse->assertDontSee('<h3 class="font-titre text-[22px] font-extrabold">'.$projet['nom'].'</h3>', false);

                continue;
            }

            $reponse
                ->assertSee($projet['nom'])
                ->assertSee('href="'.route('projets.show', $projet['slug']).'"', false);
        }
    }

    public function test_l_accueil_existe_en_anglais(): void
    {
        $this->withHeader('Accept-Language', 'en-CA,en;q=0.9')
            ->get(route('accueil'))
            ->assertOk()
            ->assertSee('<html lang="en-CA">', false)
            ->assertSee('From PR to prod, without a single click.')
            ->assertSeeInOrder(['on the road to DevOps', 'internship: March 31 to May 25, 2027', 'Montréal, Québec'])
            ->assertSeeInOrder(['merged PR', 'CI + Trivy', 'dev', 'merge into main', 'backup', 'prod'])
            ->assertSee('The rest of the drawer')
            ->assertSee('Talk infra?')
            ->assertSee('Medical triage')
            ->assertDontSee('Le reste du tiroir');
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
