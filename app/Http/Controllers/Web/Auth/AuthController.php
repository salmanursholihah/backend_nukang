<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Models\TukangLocation;
use App\Models\TukangProfile;
use App\Models\User;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    use ImageUploadTrait;

    // =========================================================
    // REGISTER (khusus customer & tukang — admin/superadmin dibuat manual/seeder)
    // =========================================================

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20|unique:users,phone',
            'password' => ['required', 'confirmed', Password::min(8)],
            'role'     => 'required|in:customer,tukang,partner',
        ]);

        $role = $request->role === 'partner' ? 'tukang' : $request->role;

        $user = DB::transaction(function () use ($request, $role) {
            $user = User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'phone'     => $request->phone,
                'password'  => Hash::make($request->password),
                'role'      => $role,
                'is_active' => true,
            ]);

            if ($role === 'tukang') {
                TukangProfile::create(['user_id' => $user->id]);
                TukangLocation::create([
                    'tukang_id' => $user->id,
                    'latitude'  => 0,
                    'longitude' => 0,
                    'is_online' => false,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user)->with('success', 'Registrasi berhasil.');
    }

    // =========================================================
    // LOGIN (satu pintu untuk semua role)
    // =========================================================

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password salah.');
        }

        if (! $user->is_active) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Akun kamu tidak aktif. Hubungi ' . ($user->isTukang() || $user->isCustomer() ? 'admin' : 'superadmin') . '.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($user)->with('success', 'Login berhasil.');
    }

    // Khusus login area admin (opsional, kalau punya route /admin/login terpisah)
    public function loginAdminOnly(Request $request): RedirectResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user->isAdmin()) {
            Auth::logout();
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akses ditolak. Hanya admin/superadmin yang bisa masuk.']);
        }

        if (! $user->is_active) {
            Auth::logout();
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun kamu tidak aktif. Hubungi superadmin.']);
        }

        $request->session()->regenerate();

        return redirect()->intended($this->redirectByRole($user)->getTargetUrl());
    }

    // =========================================================
    // LOGOUT
    // =========================================================

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil.');
    }

    // =========================================================
    // PROFILE
    // =========================================================

    public function me(Request $request): View
    {
        $user = $request->user();
        $this->loadUserRelations($user);

        return view('auth.profile', [
            'user' => $user,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'name'      => 'sometimes|string|max:255',
            'phone'     => 'sometimes|string|max:20|unique:users,phone,' . $user->id,
            'address'   => 'sometimes|string',
            'city'      => 'sometimes|string|max:100',
            'province'  => 'sometimes|string|max:100',
            'bio'       => 'sometimes|string',
            'radius_km' => 'sometimes|numeric|min:1|max:50',
            'latitude'  => 'sometimes|numeric',
            'longitude' => 'sometimes|numeric',
        ]);

        $user->update($request->only('name', 'phone'));

        if ($user->isTukang()) {
            $user->tukangProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $request->only('address', 'city', 'province', 'bio', 'radius_km', 'latitude', 'longitude')
            );
        }

        return redirect()->route('me')->with('success', 'Profil berhasil diupdate.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = $request->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password lama tidak sesuai.');
        }

        $user->update(['password' => Hash::make($request->password)]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login ulang.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = $request->user();

        if ($user->avatar) {
            $this->deleteImage($user->avatar);
        }

        $path = $this->uploadImage($request->file('avatar'), 'profiles');
        $user->update(['avatar' => $path]);

        return back()->with('success', 'Avatar berhasil diupdate.');
    }

    // =========================================================
    // HELPERS
    // =========================================================

    private function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'superadmin' => redirect()->route('superadmin.dashboard'),
            'admin'      => redirect()->route('admin.dashboard'),
            'tukang'     => redirect()->route('tukang.dashboard'),
            default      => redirect()->route('customer.orders.index'),
        };
    }

    private function loadUserRelations(User $user): void
    {
        if ($user->isTukang()) {
            $user->load(['tukangProfile', 'tukangLocation', 'tukangServices.category']);
        }
    }

    protected function uploadImage($file, string $folder): string
    {
        $directory = public_path("images/{$folder}");

        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return "images/{$folder}/{$filename}";
    }

    protected function deleteImage(?string $path): void
    {
        if (! $path) {
            return;
        }

        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}