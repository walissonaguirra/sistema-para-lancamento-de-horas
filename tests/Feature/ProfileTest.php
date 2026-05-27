<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_profile_edit(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_profile_form(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertOk();
        $response->assertViewIs('profile.edit');
        $response->assertViewHas('user', fn (User $viewUser) => $viewUser->is($user));
    }

    public function test_user_can_update_name_and_email(): void
    {
        $user = User::factory()->create([
            'name' => 'Antigo Nome',
            'email' => 'antigo@example.com',
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Novo Nome',
            'email' => 'novo@example.com',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('status');

        $user->refresh();
        $this->assertSame('Novo Nome', $user->name);
        $this->assertSame('novo@example.com', $user->email);
    }

    public function test_user_can_change_password_with_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('senha-atual'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'current_password' => 'senha-atual',
            'password' => 'nova-senha-segura',
            'password_confirmation' => 'nova-senha-segura',
        ]);

        $response->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertTrue(Hash::check('nova-senha-segura', $user->password));
    }

    public function test_password_change_requires_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('senha-atual'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'nova-senha-segura',
            'password_confirmation' => 'nova-senha-segura',
        ]);

        $response->assertSessionHasErrors('current_password');

        $user->refresh();
        $this->assertTrue(Hash::check('senha-atual', $user->password));
    }

    public function test_password_change_fails_with_wrong_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('senha-atual'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'current_password' => 'senha-errada',
            'password' => 'nova-senha-segura',
            'password_confirmation' => 'nova-senha-segura',
        ]);

        $response->assertSessionHasErrors('current_password');
    }

    public function test_email_must_be_unique_among_other_users(): void
    {
        User::factory()->create(['email' => 'ocupado@example.com']);
        $user = User::factory()->create(['email' => 'meu@example.com']);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => 'ocupado@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_user_can_keep_own_email(): void
    {
        $user = User::factory()->create(['email' => 'meu@example.com']);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Outro Nome',
            'email' => 'meu@example.com',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHasNoErrors();
    }

    public function test_ajax_request_receives_json_response(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->putJson(route('profile.update'), [
                'name' => 'Atualizado via AJAX',
                'email' => $user->email,
            ]);

        $response->assertOk();
        $response->assertJsonStructure(['status', 'redirect']);
    }
}
