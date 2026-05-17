<?php

namespace App\Support;

use App\Events\RealtimeDataChanged;
use App\Models\AksesRekamMedis;
use App\Models\Pasien;
use App\Models\RekamMedis;
use Illuminate\Broadcasting\PrivateChannel;

class RealtimeUpdates
{
    public static function patientChanged(Pasien $pasien): void
    {
        self::send(['nurse-dashboard'], ['perawat']);
        self::send(['admin-summary'], ['admin']);
        self::send(
            ['patient-dashboard', 'complaint-history'],
            userIds: self::ids($pasien->user_id, $pasien->getOriginal('user_id')),
        );
        self::send(
            ['doctor-dashboard'],
            userIds: self::ids($pasien->dokter_id, $pasien->getOriginal('dokter_id')),
        );
    }

    public static function medicalRecordChanged(RekamMedis $record): void
    {
        $patientUserId = $record->pasien?->user_id
            ?? Pasien::whereKey($record->pasien_id)->value('user_id');

        self::send(['admin-summary'], ['admin']);
        self::send(['shared-patient-records'], ['dokter']);
        self::send(['patient-dashboard', 'patient-records'], userIds: self::ids($patientUserId));
        self::send(['doctor-dashboard', 'doctor-records'], userIds: self::ids($record->dokter_id));
    }

    public static function accessChanged(AksesRekamMedis $access): void
    {
        $patientUserId = $access->pasien?->user_id
            ?? Pasien::whereKey($access->pasien_id)->value('user_id');

        self::send(['patient-dashboard'], userIds: self::ids($patientUserId));
        self::send(['doctor-dashboard', 'approved-access'], userIds: self::ids($access->dokter_id));
    }

    public static function usersChanged(): void
    {
        self::send(['admin-summary', 'admin-users'], ['admin']);
    }

    public static function dataVkChanged(): void
    {
        self::send(['admin-summary', 'admin-vk'], ['admin']);
    }

    public static function logsChanged(): void
    {
        self::send(['admin-summary', 'admin-logs'], ['admin']);
    }

    /**
     * @param  array<int, string>  $scopes
     * @param  array<int, string>  $roles
     * @param  array<int, int|string|null>  $userIds
     */
    public static function send(array $scopes, array $roles = [], array $userIds = []): void
    {
        $channels = [];

        foreach (array_unique($roles) as $role) {
            $channels[] = new PrivateChannel('role.'.$role);
        }

        foreach (self::ids(...$userIds) as $userId) {
            $channels[] = new PrivateChannel('user.'.$userId);
        }

        if ($channels === []) {
            return;
        }

        event(new RealtimeDataChanged(
            array_values($channels),
            array_values(array_unique($scopes)),
        ));
    }

    /**
     * @return array<int, int>
     */
    private static function ids(int|string|null ...$ids): array
    {
        return collect($ids)
            ->filter(fn ($id) => filled($id))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
