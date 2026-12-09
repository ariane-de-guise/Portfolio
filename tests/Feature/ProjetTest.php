<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProjetTest extends TestCase
{
    public function test_chaque_projet_a_sa_page(): void
    {
        $projets = config()->array('projets');
        $this->assertNotEmpty($projets);

        foreach (array_keys($projets) as $index) {
            $nom = config()->string("projets.$index.nom");

            $reponse = $this->get(route('projets.show', config()->string("projets.$index.slug")))
                ->assertOk()
                ->assertSee('<title>'.e($nom).' · adegiz</title>', false)
                ->assertSee($nom)
                ->assertSee(config()->string("projets.$index.accroche"))
                ->assertSee('id="contact"', false);

            foreach (config()->array("projets.$index.captures", []) as $numero => $capture) {
                $image = config()->string("projets.$index.captures.$numero.image");
                $this->assertFileExists(public_path('images/projets/'.$image));
                $reponse
                    ->assertSee('href="'.asset('images/projets/'.$image).'"', false)
                    ->assertSee('id="visionneuse"', false)
                    ->assertSee(config()->string("projets.$index.captures.$numero.legende"));
            }

            foreach (array_keys(config()->array("projets.$index.liens", [])) as $numero) {
                $reponse->assertSee('href="'.config()->string("projets.$index.liens.$numero.1").'"', false);
            }
        }
    }

    public function test_les_slugs_sont_uniques(): void
    {
        $slugs = collect(config()->array('projets'))->pluck('slug');

        $this->assertSame($slugs->count(), $slugs->unique()->count());
    }

    public function test_un_projet_inconnu_donne_404(): void
    {
        $this->get('/projets/inexistant')->assertNotFound();
    }
}
