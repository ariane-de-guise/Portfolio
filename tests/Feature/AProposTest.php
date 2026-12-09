<?php

namespace Tests\Feature;

use Tests\TestCase;

class AProposTest extends TestCase
{
    public function test_la_page_a_propos_presente_ariane_et_ses_liens(): void
    {
        $this->get(route('a-propos'))
            ->assertOk()
            ->assertSee('<title>À propos · adegiz</title>', false)
            ->assertSee('Cégep Saint-Jean-sur-Richelieu')
            ->assertSee('31 mars au 25 mai 2027')
            ->assertSee('href="mailto:ariane@adegiz.com"', false)
            ->assertSee('href="https://github.com/ariane-de-guise"', false)
            ->assertSee('href="https://www.linkedin.com/in/ariane-de-guise-a52237455/"', false)
            ->assertSee('href="https://github.com/ariane-de-guise/portfolio"', false);
    }

    public function test_la_page_a_propos_n_affiche_pas_le_bloc_de_contact(): void
    {
        $this->get(route('a-propos'))->assertDontSee('id="contact"', false);
    }
}
