<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Tests\TestCase;

class SecuriteTest extends TestCase
{
    public function test_chaque_page_porte_les_en_tetes_de_securite(): void
    {
        foreach ([route('accueil'), route('a-propos'), route('projets.show', 'le-damier')] as $adresse) {
            $this->get($adresse)
                ->assertOk()
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('X-Frame-Options', 'DENY')
                ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
                ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin')
                ->assertHeader('Permissions-Policy')
                ->assertHeaderMissing('Strict-Transport-Security');
        }
    }

    public function test_une_adresse_inconnue_porte_aussi_les_en_tetes(): void
    {
        $this->get('/nulle-part')
            ->assertNotFound()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Content-Security-Policy')
            ->assertSee('Page introuvable')
            ->assertSee('<html lang="fr-CA">', false);
    }

    public function test_les_autres_erreurs_ont_une_page_compatible_avec_la_csp(): void
    {
        config(['app.debug' => false]);
        Route::get('/_erreur', fn () => abort(500));

        $this->get('/_erreur')
            ->assertStatus(500)
            ->assertHeader('Content-Security-Policy')
            ->assertSee('<style nonce=', false)
            ->assertSee('· adegiz</title>', false)
            ->assertSee('<html lang="fr-CA">', false)
            ->assertSee('Erreur du serveur');

        $this->withUnencryptedCookie('langue', 'en')
            ->get('/_erreur')
            ->assertSee('<html lang="en-CA">', false)
            ->assertSee('Server Error');
    }

    public function test_la_csp_autorise_seulement_le_script_et_le_style_de_la_page(): void
    {
        $reponse = $this->get(route('accueil'));
        $csp = (string) $reponse->headers->get('Content-Security-Policy');

        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-([A-Za-z0-9]{40})'/", $csp);
        $nonce = $this->noncede($csp);

        $this->assertStringContainsString("style-src 'self' 'nonce-$nonce'", $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringNotContainsString('unsafe-inline', $csp);

        $reponse
            ->assertSee('<script nonce="'.$nonce.'">', false)
            ->assertSee('<style nonce="'.$nonce.'">', false);

        $this->assertNotSame($nonce, $this->noncede($this->get(route('accueil'))->headers->get('Content-Security-Policy')));
    }

    public function test_hsts_seulement_en_https(): void
    {
        $this->withHeader('X-Forwarded-Proto', 'https')
            ->get(route('accueil'))
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }

    public function test_pas_de_csp_avec_le_serveur_vite_de_developpement(): void
    {
        $chaud = storage_path('framework/testing-hot');
        File::ensureDirectoryExists(dirname($chaud));
        File::put($chaud, 'http://localhost:5173');
        Vite::useHotFile($chaud);

        try {
            $this->get(route('accueil'))
                ->assertOk()
                ->assertHeaderMissing('Content-Security-Policy')
                ->assertHeader('X-Content-Type-Options', 'nosniff');
        } finally {
            File::delete($chaud);
        }
    }

    public function test_une_methode_refusee_a_aussi_une_page_compatible(): void
    {
        $this->post(route('accueil'))
            ->assertStatus(405)
            ->assertHeader('Content-Security-Policy')
            ->assertSee('<style nonce=', false)
            ->assertSee('Erreur');
    }

    public function test_le_mode_maintenance_garde_les_en_tetes_et_la_langue(): void
    {
        $this->app->maintenanceMode()->activate([]);

        try {
            $this->withUnencryptedCookie('langue', 'en')
                ->get(route('accueil'))
                ->assertStatus(503)
                ->assertHeader('Content-Security-Policy')
                ->assertHeader('X-Frame-Options', 'DENY')
                ->assertSee('<html lang="en-CA">', false);
        } finally {
            $this->app->maintenanceMode()->deactivate();
        }
    }

    private function noncede(?string $csp): string
    {
        preg_match("/'nonce-([A-Za-z0-9]{40})'/", (string) $csp, $trouve);

        return $trouve[1] ?? '';
    }
}
