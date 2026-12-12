<?php

namespace Tests\Feature;

use App\Support\Catalogue;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class ProjetTest extends TestCase
{
    public function test_chaque_projet_a_sa_page_dans_chaque_langue(): void
    {
        foreach (['fr' => 'fr-CA', 'en' => 'en-CA'] as $langue => $balise) {
            App::setLocale($langue);
            $projets = app(Catalogue::class)->tous();
            $this->assertNotEmpty($projets);

            foreach ($projets as $projet) {
                $this->assertIsString($projet['nom']);
                $this->assertIsString($projet['slug']);
                $this->assertIsString($projet['accroche']);
                $this->assertIsArray($projet['captures']);
                $this->assertIsArray($projet['liens']);
                $this->assertNotEmpty($projet['description']);

                $reponse = $this->withUnencryptedCookie('langue', $langue)
                    ->get(route('projets.show', $projet['slug']))
                    ->assertOk()
                    ->assertSee('<html lang="'.$balise.'">', false)
                    ->assertSee('<title>'.e($projet['nom']).'</title>', false)
                    ->assertSee($projet['nom'])
                    ->assertSee($projet['accroche'])
                    ->assertSee('id="contact"', false);

                foreach ($projet['captures'] as $capture) {
                    $this->assertIsArray($capture);
                    $this->assertIsString($capture['image']);
                    $this->assertIsString($capture['legende']);
                    $this->assertNotSame('', $capture['legende']);
                    $this->assertFileExists(public_path('images/projets/'.$capture['image']));
                    $reponse
                        ->assertSee('href="'.asset('images/projets/'.$capture['image']).'"', false)
                        ->assertSee('id="visionneuse"', false)
                        ->assertSee($capture['legende']);
                }

                foreach ($projet['liens'] as $lien) {
                    $this->assertIsArray($lien);
                    $this->assertIsString($lien[0]);
                    $this->assertIsString($lien[1]);
                    $reponse->assertSee($lien[0])->assertSee('href="'.$lien[1].'"', false);
                }
            }
        }
    }

    public function test_les_images_larges_ont_une_version_telephone(): void
    {
        $this->get(route('projets.show', 'le-damier'))
            ->assertSee('<source', false)
            ->assertSee('media="(max-width: 639px)"', false)
            ->assertSee('srcset="'.asset('images/projets/damier-bon-coup-telephone.webp').'"', false)
            ->assertDontSee('min-w-[660px]', false);

        $this->get(route('projets.show', 'http-fait-main'))->assertDontSee('<source', false);

        foreach (glob(public_path('images/projets/*-telephone.webp')) ?: [] as $telephone) {
            $this->assertFileExists(str_replace('-telephone.webp', '.webp', $telephone));
        }
    }

    public function test_les_sous_titres_de_la_video_suivent_la_langue_du_site(): void
    {
        foreach (['chatvardage', 'pokeledger', 'gamejam'] as $slug) {
            foreach (['mp4', 'webp', 'fr.vtt', 'en.vtt'] as $extension) {
                $this->assertFileExists(public_path("videos/$slug.$extension"));
            }

            foreach (['fr', 'en'] as $langue) {
                $reponse = $this->withUnencryptedCookie('langue', $langue)
                    ->get(route('projets.show', $slug))
                    ->assertOk()
                    ->assertSee('<source src="'.asset("videos/$slug.mp4").'" type="video/mp4">', false)
                    ->assertSee('poster="'.asset("videos/$slug.webp").'"', false);

                preg_match_all('/<track[^>]*>/', (string) $reponse->getContent(), $pistes);
                $this->assertCount(2, $pistes[0]);

                foreach ($pistes[0] as $piste) {
                    preg_match('/srclang="(\w+)"/', $piste, $trouve);
                    $code = $trouve[1] ?? '';
                    $this->assertStringContainsString('src="'.asset("videos/$slug.$code.vtt").'"', $piste);
                    $this->assertSame($code === $langue, str_contains($piste, 'default'));
                }
            }
        }

        $this->get(route('projets.show', 'le-damier'))->assertDontSee('<video', false);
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
