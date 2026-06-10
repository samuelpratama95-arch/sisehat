<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['login'])
            ->orWhere('nama_user', $credentials['login'])
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Email/nama pengguna atau kata sandi tidak valid.']);
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        $redirectTo = $user->role === 'employee'
            ? route('entryform.employee')
            : route('dashboard');

        return redirect()->intended($redirectTo);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_umkm' => ['required', 'string', 'max:150'],
            'nama_owner' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'age' => ['required', 'integer', 'min:1', 'max:120'],
            'business_type' => ['required', 'string', 'max:100'],
            'company_age' => ['required', 'integer', 'min:0'],
            'terms' => ['accepted'],
        ]);

        $jenisBisnis = $this->mapBusinessType($validated['business_type']);

        $umkm = Umkm::create([
            'nama_umkm' => $validated['nama_umkm'],
            'jenis_bisnis' => $jenisBisnis,
            'umur_perusahaan' => $validated['company_age'],
        ]);

        $user = User::create([
            'id_umkm' => $umkm->id_umkm,
            'nama_user' => $validated['nama_owner'],
            'name' => $validated['nama_owner'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'owner',
            'gender' => $validated['gender'] === 'male' ? 1 : 2,
            'age' => $validated['age'],
            'business_type' => $jenisBisnis,
            'company_age' => $validated['company_age'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function mapBusinessType(string $type): string
    {
        return match ($type) {
            'fashion' => 'Fashion / Tekstil',
            'fnb' => 'Kuliner / Makanan & Minuman',
            'tech' => 'Teknologi',
            default => 'Lainnya',
        };
    }
}
