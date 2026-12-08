<?php

namespace Tests\Unit\Models;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_mot_de_passe_est_enregistre_hache(): void
    {
        $user = User::factory()->create(['password' => 'secret-de-test']);

        $this->assertNotSame('secret-de-test', $user->getAttributes()['password']);
        $this->assertTrue(Hash::check('secret-de-test', $user->password));
    }

    public function test_la_date_de_verification_est_une_date(): void
    {
        $user = User::factory()->create();

        $this->assertInstanceOf(Carbon::class, $user->email_verified_at);
    }

    public function test_les_champs_sensibles_sont_caches(): void
    {
        $user = User::factory()->create();

        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertArrayNotHasKey('remember_token', $user->toArray());
    }
}
