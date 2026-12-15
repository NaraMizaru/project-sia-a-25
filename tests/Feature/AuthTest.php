<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_welcome_from_root()
    {
        $response = $this->get('/');

        $response->assertRedirect(route('welcome'));
    }

    public function test_welcome_page_renders_successfully()
    {
        $response = $this->get(route('welcome'));

        $response->assertStatus(200);
        $response->assertSee('LOGIN');
    }

    public function test_user_can_login_with_username_and_logout()
    {
        $user = User::factory()->create([
            'username' => 'anggia',
            'email' => 'anggia@baber.test',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post('/login', [
            'username' => 'anggia',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect(route('welcome'));
        $this->assertGuest();
    }
}
