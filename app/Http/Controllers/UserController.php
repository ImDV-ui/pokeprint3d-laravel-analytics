<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(6)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
            'is_admin' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        AnalyticsService::track(
            Analytic::KEY_USER_REGISTERED,
            'auth',
            [
                'user_id' => $user->id,
                'metadata' => ['city' => $user->city],
            ],
            $request,
        );

        return redirect()->route('products.index')
            ->with('success', '¡Cuenta creada con éxito! Bienvenido a PolyForge 3D.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            AnalyticsService::track(
                Analytic::KEY_USER_LOGIN,
                'auth',
                [
                    'user_id' => Auth::id(),
                    'metadata' => ['remember' => $remember],
                ],
                $request,
            );

            return redirect()->intended(route('products.index'))
                ->with('success', 'Has iniciado sesión correctamente.');
        }

        AnalyticsService::track(
            Analytic::KEY_USER_LOGIN_FAILED,
            'auth',
            [
                'metadata' => ['email_attempted' => $credentials['email']],
            ],
            $request,
        );

        return back()
            ->withErrors(['email' => 'Las credenciales no coinciden con nuestros registros.'])
            ->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        $userId = Auth::id();

        AnalyticsService::track(
            Analytic::KEY_USER_LOGOUT,
            'auth',
            ['user_id' => $userId],
            $request,
        );

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Sesión cerrada correctamente.');
    }

    public function editProfile(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ]);

        $changedFields = [];
        foreach (['name', 'email', 'phone', 'address', 'city', 'postal_code'] as $field) {
            if (($user->{$field} ?? '') !== ($validated[$field] ?? '')) {
                $changedFields[] = $field;
            }
        }

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
            $changedFields[] = 'password';
        }

        $user->update($updateData);

        AnalyticsService::track(
            Analytic::KEY_USER_PROFILE_UPDATED,
            'auth',
            [
                'user_id' => $user->id,
                'metadata' => ['changed_fields' => $changedFields],
            ],
            $request,
        );

        return back()->with('success', 'Tus datos han sido actualizados correctamente.');
    }

    public function destroyAccount(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ], [
            'current_password.current_password' => 'La contraseña actual no es correcta.',
        ]);

        $user = $request->user();
        $userId = $user->id;
        $userEmail = $user->email;

        AnalyticsService::track(
            Analytic::KEY_USER_ACCOUNT_DELETED,
            'auth',
            [
                'user_id' => $userId,
                'metadata' => ['deleted_email' => $userEmail],
            ],
            $request,
        );

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Tu cuenta ha sido eliminada permanentemente.');
    }
}
