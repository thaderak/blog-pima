<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guests are redirected when accessing the profile page.
     */
    public function test_guests_cannot_access_profile_page(): void
    {
        $response = $this->get('/mi-cuenta');

        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated users can render their profile page.
     */
    public function test_authenticated_user_can_view_profile_page(): void
    {
        $user = User::create([
            'name' => 'Elena Paredes',
            'email' => 'elena@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($user)->get('/mi-cuenta');

        $response->assertStatus(200);
        $response->assertSee('Mi Cuenta Pima');
        $response->assertSee('Elena Paredes');
        $response->assertSee('Información Personal');
        $response->assertSee('Seguridad y Contraseña');
    }

    /**
     * Test authenticated user can update profile details, monogram color, and textile preferences.
     */
    public function test_user_can_update_profile_information_and_preferences(): void
    {
        $user = User::create([
            'name' => 'Elena Paredes',
            'email' => 'elena@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user)->put('/mi-cuenta', [
            'name' => 'Elena Paredes Vega',
            'email' => 'elena.vega@example.com',
            'phone' => '+51 987 654 321',
            'city' => 'Lima, Perú',
            'bio' => 'Amante del diseño minimalista y sábanas de algodón Pima.',
            'preferred_weave' => 'saten',
            'avatar_color' => 'gold',
            'newsletter_subscribed' => '1',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('success');

        $user->refresh();

        $this->assertSame('Elena Paredes Vega', $user->name);
        $this->assertSame('elena.vega@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
        $this->assertSame('+51 987 654 321', $user->phone);
        $this->assertSame('Lima, Perú', $user->city);
        $this->assertSame('saten', $user->preferred_weave);
        $this->assertSame('gold', $user->avatar_color);
        $this->assertTrue($user->newsletter_subscribed);
        $this->assertSame('EP', $user->initials);
    }

    /**
     * Test email uniqueness validation on profile update ignores own email and rejects duplicates.
     */
    public function test_user_cannot_update_email_to_an_existing_users_email(): void
    {
        User::create([
            'name' => 'Otro Usuario',
            'email' => 'ocupado@example.com',
            'password' => Hash::make('password123'),
        ]);

        $user = User::create([
            'name' => 'Elena Paredes',
            'email' => 'elena@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($user)->put('/mi-cuenta', [
            'name' => 'Elena Paredes',
            'email' => 'ocupado@example.com',
            'avatar_color' => 'charcoal',
        ]);

        $response->assertSessionHasErrors('email', null, 'profileUpdate');
        $this->assertSame('elena@example.com', $user->fresh()->email);
    }

    /**
     * Test user can update password with correct current password.
     */
    public function test_user_can_update_password(): void
    {
        $user = User::create([
            'name' => 'Elena Paredes',
            'email' => 'elena@example.com',
            'password' => Hash::make('oldpassword123'),
        ]);

        $response = $this->actingAs($user)->put('/mi-cuenta/password', [
            'current_password' => 'oldpassword123',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('success');
        $this->assertTrue(Hash::check('newpassword456', $user->fresh()->password));
    }

    /**
     * Test user cannot update password when current password is wrong.
     */
    public function test_user_cannot_update_password_with_wrong_current_password(): void
    {
        $user = User::create([
            'name' => 'Elena Paredes',
            'email' => 'elena@example.com',
            'password' => Hash::make('oldpassword123'),
        ]);

        $response = $this->actingAs($user)->put('/mi-cuenta/password', [
            'current_password' => 'incorrecta',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $response->assertSessionHasErrors('current_password', null, 'passwordUpdate');
        $this->assertTrue(Hash::check('oldpassword123', $user->fresh()->password));
    }

    /**
     * Test user can delete their own account with valid password confirmation.
     */
    public function test_user_can_delete_their_account(): void
    {
        $user = User::create([
            'name' => 'Elena Paredes',
            'email' => 'elena@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($user)->delete('/mi-cuenta', [
            'delete_password' => 'password123',
        ]);

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $response->assertRedirect(route('home'));
    }

    /**
     * Test navbar shows link to profile page for authenticated users.
     */
    public function test_navbar_links_to_profile_page_for_authenticated_users(): void
    {
        $user = User::create([
            'name' => 'Camila Valdivia',
            'email' => 'camila@example.com',
            'password' => Hash::make('password123'),
            'avatar_color' => 'terracotta',
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('profile.edit'));
        $response->assertSee('Mi Perfil y Preferencias');
        $response->assertSee('CV');
    }
}
