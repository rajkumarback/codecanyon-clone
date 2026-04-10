<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;

class AdminAuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()
            ->where('email', $credentials['email'])
            ->where('role', 'admin')
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Invalid admin credentials.',
                ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()
            ->intended(route('admin.dashboard'))
            ->with('success', 'Admin login successful.');
    }

    public function showForgotPasswordForm(): View
    {
        return view('admin.auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $isAdmin = User::query()
            ->where('email', $validated['email'])
            ->where('role', 'admin')
            ->exists();

        if (! $isAdmin) {
            return back()->withErrors([
                'email' => 'Only admin accounts can reset from this page.',
            ]);
        }

        $status = Password::sendResetLink([
            'email' => $validated['email'],
        ]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        return back()->withErrors([
            'email' => __($status),
        ]);
    }

    public function dashboard(): View
    {
        return view('admin.dashboard');
    }

    public function editProfile(Request $request): View
    {
        return view('admin.edit-profile', [
            'admin' => $request->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $admin = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($admin->id),
            ],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];

        if ($request->boolean('change_password')) {
            $request->validate([
                'password' => ['required', 'confirmed', 'min:8'],
            ]);

            $admin->password = $request->string('password')->toString();
        }

        if ($request->hasFile('profile_image')) {
            $oldImagePath = ltrim((string) $admin->profile_image, '/');

            if ($oldImagePath !== '' && $oldImagePath !== 'assets/admin/profile_avatar/default-avatar.png') {
                $oldPublicFile = public_path($oldImagePath);
                $oldStorageFile = storage_path('app/public/'.$oldImagePath);

                if (File::exists($oldPublicFile) && File::isFile($oldPublicFile)) {
                    File::delete($oldPublicFile);
                }

                // Backward compatibility for previously stored files on the "public" disk.
                if (File::exists($oldStorageFile) && File::isFile($oldStorageFile)) {
                    File::delete($oldStorageFile);
                }
            }

            $uploadDirectory = public_path('assets/admin/profile_avatar');
            File::ensureDirectoryExists($uploadDirectory);

            $fileName = $request->file('profile_image')->hashName();
            $request->file('profile_image')->move($uploadDirectory, $fileName);

            $admin->profile_image = 'assets/admin/profile_avatar/'.$fileName;
        }

        $admin->save();

        return back()->with('status', 'Profile updated successfully.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Admin logged out successfully.');
    }
}
