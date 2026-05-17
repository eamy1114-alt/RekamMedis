<?php

namespace App\Providers;

use App\Models\AksesRekamMedis;
use App\Models\DataVK;
use App\Models\LogAktivitas;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\User;
use App\Support\RealtimeUpdates;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Pasien::saved(fn (Pasien $pasien) => RealtimeUpdates::patientChanged($pasien));
        Pasien::deleted(fn (Pasien $pasien) => RealtimeUpdates::patientChanged($pasien));

        RekamMedis::saved(fn (RekamMedis $record) => RealtimeUpdates::medicalRecordChanged($record));
        RekamMedis::deleted(fn (RekamMedis $record) => RealtimeUpdates::medicalRecordChanged($record));

        AksesRekamMedis::saved(fn (AksesRekamMedis $access) => RealtimeUpdates::accessChanged($access));
        AksesRekamMedis::deleted(fn (AksesRekamMedis $access) => RealtimeUpdates::accessChanged($access));

        User::saved(fn () => RealtimeUpdates::usersChanged());
        User::deleted(fn () => RealtimeUpdates::usersChanged());

        DataVK::saved(fn () => RealtimeUpdates::dataVkChanged());
        DataVK::deleted(fn () => RealtimeUpdates::dataVkChanged());

        LogAktivitas::saved(fn () => RealtimeUpdates::logsChanged());
        LogAktivitas::deleted(fn () => RealtimeUpdates::logsChanged());

        RateLimiter::for('role-login', function (Request $request) {
            $identifier = $request->input('username') ?? 'guest';

            return Limit::perMinute(5)->by(
                Str::lower((string) $identifier).'|'.$request->ip()
            );
        });

        RateLimiter::for('public-registration', function (Request $request) {
            return Limit::perHour(10)->by($request->ip());
        });
    }
}
