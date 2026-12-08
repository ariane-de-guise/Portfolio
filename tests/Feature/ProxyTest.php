<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ProxyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/_essai-proxy', fn () => url('/'));
    }

    public function test_les_liens_suivent_le_https_du_reverse_proxy(): void
    {
        $this->get('/_essai-proxy', [
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'adegiz.com',
            'X-Forwarded-Port' => '443',
        ])->assertSeeText('https://adegiz.com');
    }

    public function test_sans_proxy_les_liens_restent_en_http(): void
    {
        $this->get('/_essai-proxy')->assertSeeText('http://localhost');
    }
}
