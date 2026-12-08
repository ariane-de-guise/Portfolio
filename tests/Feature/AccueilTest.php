<?php

namespace Tests\Feature;

use Tests\TestCase;

class AccueilTest extends TestCase
{
    public function test_la_page_d_accueil_repond(): void
    {
        $this->get('/')->assertOk();
    }
}
