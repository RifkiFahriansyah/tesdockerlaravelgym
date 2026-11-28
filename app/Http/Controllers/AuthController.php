<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login atau cek status akun Anda.',
            'phone.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_MEMBER,
            'account_status' => User::ACCOUNT_PENDING,
            'status_token' => Str::random(40),
        ]);

        return redirect()
            ->route('account.status', $user->status_token)
            ->with('success', 'Pendaftaran akun berhasil dikirim! Simpan tautan halaman ini untuk memantau persetujuan admin.');
    }

    public function showStatus(string $token): View
    {
        $user = User::where('status_token', $token)->firstOrFail();

        return view('auth.status', compact('user'));
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau kata sandi tidak sesuai. Periksa kembali data Anda.');
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->isAccountApproved()) {
            $status = $user->account_status;
            $reason = $user->rejection_reason;
            $token = $user->status_token;

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = $status === User::ACCOUNT_REJECTED
                ? 'Akun Anda ditolak oleh admin.' . ($reason ? " Alasan: {$reason}" : '')
                : 'Akun Anda masih menunggu persetujuan admin sebelum dapat login.';

            return redirect()->route('login')
                ->withInput($request->only('email'))
                ->with('error', $message)
                ->with('status_link', $token ? route('account.status', $token) : null);
        }

        $request->session()->regenerate();

        return $this->redirectByRole($user)
            ->with('success', "Selamat datang kembali, {$user->name}!");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah keluar dari aplikasi.');
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('member.dashboard');
    }
}
