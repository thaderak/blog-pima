<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's editorial profile and settings page.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'avatarThemes' => User::AVATAR_THEMES,
            'weavePreferences' => User::WEAVE_PREFERENCES,
        ]);
    }

    /**
     * Update the user's personal profile and textile preferences.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validateWithBag('profileUpdate', [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:400'],
            'preferred_weave' => [
                'nullable',
                'string',
                Rule::in(array_keys(User::WEAVE_PREFERENCES)),
            ],
            'avatar_color' => [
                'required',
                'string',
                Rule::in(array_keys(User::AVATAR_THEMES)),
            ],
            'newsletter_subscribed' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'name.max' => 'El nombre no puede superar los 255 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya pertenece a otra cuenta.',
            'phone.max' => 'El teléfono no debe superar los 30 caracteres.',
            'city.max' => 'La ciudad no debe superar los 120 caracteres.',
            'bio.max' => 'La biografía no debe superar los 400 caracteres.',
            'preferred_weave.in' => 'La preferencia textil seleccionada no es válida.',
            'avatar_color.in' => 'El tono de monograma seleccionado no es válido.',
        ]);

        $emailChanged = $validated['email'] !== $user->email;

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'city' => $validated['city'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'preferred_weave' => ($validated['preferred_weave'] ?? null) ?: null,
            'avatar_color' => $validated['avatar_color'],
            'newsletter_subscribed' => $request->boolean('newsletter_subscribed'),
        ]);

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Tu perfil editorial ha sido actualizado con éxito.');
    }

    /**
     * Update the user's password securely.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validateWithBag('passwordUpdate', [
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Ingresa tu contraseña actual para confirmar.',
            'current_password.current_password' => 'La contraseña actual ingresada no es correcta.',
            'password.required' => 'Ingresa una nueva contraseña.',
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Tu contraseña ha sido actualizada de forma segura.');
    }

    /**
     * Permanently delete the user's account after password confirmation.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('accountDeletion', [
            'delete_password' => ['required', 'string', 'current_password'],
        ], [
            'delete_password.required' => 'Ingresa tu contraseña para confirmar la eliminación.',
            'delete_password.current_password' => 'La contraseña ingresada no coincide con tu cuenta.',
        ]);

        /** @var User $user */
        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('info', 'Tu cuenta editorial ha sido eliminada permanentemente.');
    }
}
