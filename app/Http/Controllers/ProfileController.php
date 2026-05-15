<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\EmailChangeRequest;
use App\Models\User;
use App\Notifications\VerifyNewEmailCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'pendingEmailChange' => $request->user()->pendingEmailChange,
            'canDeleteOwnAccount' => $this->canDeleteOwnAccount($request->user()),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();
        $requestedEmail = $validated['email'];
        unset($validated['email'], $validated['profile_photo']);

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            $validated['profile_photo_path'] = $request->file('profile_photo')
                ->store('profile-photos', 'public');
        }

        $user->fill($validated);
        $user->save();

        if ($requestedEmail !== $user->email) {
            $this->sendEmailChangeCode($user->id, $requestedEmail);

            return Redirect::route('profile.edit')->with('status', 'email-change-code-sent');
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function verifyEmailChange(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();
        $pending = $user->pendingEmailChange;

        if (! $pending || $pending->expires_at->isPast() || ! Hash::check($validated['code'], $pending->code_hash)) {
            return back()->withErrors([
                'code' => 'Kode verifikasi tidak valid atau sudah kedaluwarsa.',
            ]);
        }

        if (User::where('email', $pending->new_email)->whereKeyNot($user->id)->exists()) {
            return back()->withErrors([
                'code' => 'Email baru sudah digunakan akun lain.',
            ]);
        }

        $user->forceFill([
            'email' => $pending->new_email,
            'email_verified_at' => now(),
        ])->save();

        $pending->delete();

        return Redirect::route('profile.edit')->with('status', 'email-updated');
    }

    public function resendEmailChange(Request $request): RedirectResponse
    {
        $pending = $request->user()->pendingEmailChange;

        if (! $pending) {
            return Redirect::route('profile.edit')->with('error', 'Tidak ada perubahan email yang menunggu verifikasi.');
        }

        $this->sendEmailChangeCode($request->user()->id, $pending->new_email);

        return Redirect::route('profile.edit')->with('status', 'email-change-code-sent');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if (! $this->canDeleteOwnAccount($user)) {
            return back()->withErrors([
                'password' => 'Akun admin terakhir tidak bisa dihapus sebelum ada admin lain.',
            ], 'userDeletion');
        }

        Auth::logout();

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    private function sendEmailChangeCode(int $userId, string $newEmail): void
    {
        $code = (string) random_int(100000, 999999);

        EmailChangeRequest::updateOrCreate(
            ['user_id' => $userId],
            [
                'new_email' => $newEmail,
                'code_hash' => Hash::make($code),
                'expires_at' => now()->addMinutes(10),
            ],
        );

        Notification::route('mail', $newEmail)->notify(new VerifyNewEmailCode($code));
    }

    private function canDeleteOwnAccount(User $user): bool
    {
        return ! $user->isAdmin()
            || User::where('role', 'admin')->whereKeyNot($user->id)->exists();
    }
}
