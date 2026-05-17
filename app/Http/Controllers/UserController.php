<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules($request));
        $validated = $this->normalizeRoleFields($validated);
        $validated['password'] = Hash::make($validated['password']);
        $validated['approved_at'] = now();

        $user = User::create($validated);

        event(new Registered($user));

        $this->log('Menambah user: '.$validated['name'].' ('.$validated['role'].')');

        return redirect()->route('dashboard.admin')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if (blank($request->input('password'))) {
            $request->merge([
                'password' => null,
                'password_confirmation' => null,
            ]);
        }

        $validated = $request->validate($this->rules($request, $user));
        $validated = $this->normalizeRoleFields($validated);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $validated['approved_at'] = $user->approved_at ?? now();
        $user->update($validated);

        $this->log('Mengubah user: '.$user->name.' ('.$user->role.')');

        return redirect()->route('dashboard.admin')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri!');
        }
        
        if ($user->role === 'admin' && auth()->user()->id !== $user->id) {
            return back()->with('error', 'Tidak bisa menghapus admin lain!');
        }
        
        $nama = $user->name;
        $role = $user->role;

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $user->delete();
        
        $this->log('Menghapus user: '.$nama.' ('.$role.')');
        
        return back()->with('success', 'User '.$nama.' berhasil dihapus!');
    }

    private function rules(Request $request, ?User $user = null): array
    {
        $userId = $user?->id;
        $passwordRules = $user
            ? ['nullable', 'confirmed', Rules\Password::defaults()]
            : ['required', 'confirmed', Rules\Password::defaults()];

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($userId)],
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($userId)],
            'password' => $passwordRules,
            'role' => ['required', Rule::in(['admin', 'dokter', 'perawat', 'pasien'])],
            'id_dokter' => [
                Rule::requiredIf(in_array($request->input('role'), ['dokter', 'perawat'], true)),
                'nullable',
                'string',
                'max:255',
                Rule::unique('users', 'id_dokter')->ignore($userId),
            ],
            'poli' => [
                Rule::requiredIf($request->input('role') === 'dokter'),
                'nullable',
                Rule::in(config('poli.options')),
            ],
            'nik' => [
                Rule::requiredIf($request->input('role') === 'pasien'),
                'nullable',
                'string',
                'size:16',
                Rule::unique('users', 'nik')->ignore($userId),
            ],
            'tanggal_lahir' => [
                Rule::requiredIf($request->input('role') === 'pasien'),
                'nullable',
                'date',
            ],
        ];
    }

    private function log(string $activity): void
    {
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => $activity,
            'ip_address' => request()->ip(),
        ]);
    }

    private function normalizeRoleFields(array $validated): array
    {
        if (! in_array($validated['role'], ['dokter', 'perawat'], true)) {
            $validated['id_dokter'] = null;
        }

        if (! in_array($validated['role'], ['dokter', 'perawat'], true)) {
            $validated['poli'] = null;
        }

        if ($validated['role'] !== 'pasien') {
            $validated['nik'] = null;
            $validated['tanggal_lahir'] = null;
        }

        return $validated;
    }
}
