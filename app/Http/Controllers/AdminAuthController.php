<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function showAdminLogin(): View|RedirectResponse
    {
        return $this->showLogin(User::ROLE_ADMIN);
    }

    public function showSuperadminLogin(): View|RedirectResponse
    {
        return $this->showLogin(User::ROLE_SUPERADMIN);
    }

    public function authenticateAdmin(Request $request): RedirectResponse
    {
        return $this->authenticate($request, User::ROLE_ADMIN);
    }

    public function authenticateSuperadmin(Request $request): RedirectResponse
    {
        return $this->authenticate($request, User::ROLE_SUPERADMIN);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $loginRoute = $request->user()->role === User::ROLE_SUPERADMIN
            ? 'superadmin.login'
            : 'admin.login';

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($loginRoute);
    }

    private function showLogin(string $role): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->role === $role) {
            return redirect()->route($role.'.dashboard');
        }

        return view('admin.login', [
            'role' => $role,
            'defaultEmail' => config("admin.accounts.{$role}.email"),
        ]);
    }

    private function authenticate(Request $request, string $role): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $credentials = [
            'email' => Str::lower(trim($validated['email'])),
            'password' => $validated['password'],
            'role' => $role,
        ];

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'The provided credentials are invalid.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route($role.'.dashboard');
    }
}
