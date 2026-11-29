<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InactiveAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'email' => 'inactive@sonelhotel.com',
            'password' => 'password',
        ]);

        $user->forceFill([
            'is_active' => false,
        ])->save();

        $response = $this->post('/login', [
            'email' => 'inactive@sonelhotel.com',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_active_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'active@sonelhotel.com',
            'password' => 'password',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => 'active@sonelhotel.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
    }
}
