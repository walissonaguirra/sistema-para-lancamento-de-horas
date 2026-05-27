<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_form_is_accessible_to_guests(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
    }

    public function test_new_user_can_register_with_valid_data(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
            'password' => 'senha-secreta',
            'password_confirmation' => 'senha-secreta',
        ]);

        $response->assertRedirect('/home');

        $user = User::firstWhere('email', 'maria@example.com');
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('senha-secreta', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_requires_password_confirmation(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
            'password' => 'senha-secreta',
            'password_confirmation' => 'outra-coisa',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'maria@example.com']);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post(route('register'), [
            'name' => 'Outro Usuário',
            'email' => 'existing@example.com',
            'password' => 'senha-secreta',
            'password_confirmation' => 'senha-secreta',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
