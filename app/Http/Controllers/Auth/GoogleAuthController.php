<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback()
    {
        $google   = Socialite::driver('google')->user();
        $email    = strtolower($google->getEmail());
        $verified = $google->user['email_verified'] ?? false;
        $role     = $verified ? $this->roleFor($email) : null;

        if (! $role) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Gunakan akun email kampus UPNVJ untuk masuk.']);
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = $user->name ?: $google->getName();
        $user->google_id = $google->getId();
        $user->role = $role;                                   // diset manual, bukan mass assignment
        $user->password ??= Hash::make(Str::random(40));       // kolom wajib, tidak dipakai untuk login
        $user->email_verified_at ??= now();
        $user->save();

        Auth::login($user, remember: true);
        request()->session()->regenerate();

        return redirect()->route('dashboard');
    }

    private function roleFor(string $email): ?string
    {
        if (in_array($email, config('campus.admin_emails'), true)) {
            return 'admin';
        }

        $domain = Str::after($email, '@');

        if (in_array($domain, config('campus.student_domains'), true)) return 'mahasiswa';
        if (in_array($domain, config('campus.staff_domains'), true))   return 'dosen';

        return null;
    }
}