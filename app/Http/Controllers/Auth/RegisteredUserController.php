<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Catat aktivitas registrasi ke log
     */
    private function logActivity($aktivitas, $detail = null)
    {
        LogAktivitas::create([
            'user_id' => auth()->id() ?? 0,
            'aktivitas' => $aktivitas,
            'ip_address' => request()->ip(),
            'detail' => $detail ? json_encode($detail) : null
        ]);
    }

    /**
     * Register standar dari scaffold Breeze.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $baseUsername = str($request->email)->before('@')->slug('_')->toString() ?: 'user';
        $username = $baseUsername;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $baseUsername.'_'.$counter++;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $username,
            'password' => Hash::make($request->password),
            'role' => 'pasien',
            'approved_at' => now(),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

    /**
     * Register Pasien (Tanpa CAPTCHA + Verifikasi Email)
     */
    public function storePasien(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'username' => 'required|string|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'tanggal_lahir' => 'required|date',
            // 🔥 HAPUS validasi 'captcha'
        ]);

        // 🔥 HAPUS validasi CAPTCHA

        $user = User::create([
            'name' => $request->name,
            'nik' => $request->nik,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'tanggal_lahir' => $request->tanggal_lahir,
            'role' => 'pasien',
            'approved_at' => now(),
        ]);

        event(new Registered($user));

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan cek email untuk verifikasi.');
    }

    /**
     * Register Dokter (Tanpa CAPTCHA + Verifikasi Email)
     */
    public function storeDokter(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'id_dokter' => [
                'required',
                'string',
                Rule::unique('users', 'id_dokter'),
                Rule::unique('users', 'username'),
            ],
            'poli' => ['required', Rule::in(config('poli.options'))],
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // 🔥 HAPUS validasi 'captcha'
        ]);

        $user = User::create([
            'name' => $request->name,
            'id_dokter' => $request->id_dokter,
            'poli' => $request->poli,
            'email' => $request->email,
            'username' => $request->id_dokter,
            'password' => Hash::make($request->password),
            'role' => 'dokter',
            'approved_at' => now(),
        ]);

        event(new Registered($user));

        return redirect()->route('login')
            ->with('success', 'Registrasi dokter berhasil! Link verifikasi sudah dikirim ke email Anda.');
    }

    /**
     * Register Admin (Tanpa CAPTCHA + Verifikasi Email)
     */
    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'username' => 'required|string|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // 🔥 HAPUS validasi 'captcha'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'approved_at' => now(),
        ]);

        event(new Registered($user));

        return redirect()->route('login')
            ->with('success', 'Registrasi admin berhasil! Silakan cek email untuk verifikasi.');
    }

    /**
     * Register Perawat (Tanpa CAPTCHA + Verifikasi Email)
     */
    public function storePerawat(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'id_perawat' => [
                'required',
                'string',
                Rule::unique('users', 'id_dokter'),
                Rule::unique('users', 'username'),
            ],
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // 🔥 HAPUS validasi 'captcha'
        ]);

        $user = User::create([
            'name' => $request->name,
            'id_dokter' => $request->id_perawat,
            'email' => $request->email,
            'username' => $request->id_perawat,
            'password' => Hash::make($request->password),
            'role' => 'perawat',
            'poli' => null,
            'approved_at' => now(),
        ]);

        event(new Registered($user));

        return redirect()->route('login')
            ->with('success', 'Registrasi perawat berhasil! Link verifikasi sudah dikirim ke email Anda.');
    }
}
