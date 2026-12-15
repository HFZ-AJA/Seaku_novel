<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    private function generateMemberCode(): string
    {
        for ($i = 0; $i < 20; $i++) {
            $code = '1926' . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            if (! User::where('member_code', $code)->exists()) {
                return $code;
            }
        }

        return '1926' . Str::random(6);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'member_code';

        if (Auth::attempt([$loginField => $request->email, 'password' => $request->password], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('explore'))
                ->with('success', 'Selamat datang kembali di Portal SeakuNovel, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'ID Pembaca / Email atau Password yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'member_code' => $this->generateMemberCode(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'bio' => 'Pembaca & Penulis baru di Portal SeakuNovel.',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('explore')
            ->with('success', 'Akun portal berhasil dibuat! Selamat membaca, ' . $user->name . '.');
    }

    public function demoLogin(Request $request)
    {
        $demoUser = User::firstOrCreate(
            ['email' => 'pembaca.setia@seakunovel.id'],
            [
                'member_code' => '19260842',
                'name' => 'Raka Pratama',
                'password' => 'seakunovel2026',
                'bio' => 'Pecinta kisah fantasi Nusantara dan fiksi ilmiah.',
            ]
        );

        Auth::login($demoUser);
        $request->session()->regenerate();

        return redirect()->route('explore')
            ->with('success', 'Berhasil masuk menggunakan Akun Demo SeakuNovel!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah keluar dari portal SeakuNovel.');
    }
}
