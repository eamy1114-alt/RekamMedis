<?php

namespace App\Console\Commands;

use App\Models\DataVK;
use App\Models\Pasien;
use App\Models\RekamMedis;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;

class MigrateEncryptionToAES256 extends Command
{
    protected $signature = 'encryption:migrate-aes256 {--dry-run : Count rows without saving changes}';

    protected $description = 'Re-save encryptable model fields so legacy plaintext values are encrypted.';

    public function handle(): int
    {
        $models = [
            Pasien::class,
            RekamMedis::class,
            DataVK::class,
        ];

        $dryRun = (bool) $this->option('dry-run');
        $updated = 0;

        foreach ($models as $modelClass) {
            /** @var Model $model */
            $model = new $modelClass();
            $fields = method_exists($model, 'getEncryptable') ? $model->getEncryptable() : [];

            if ($fields === []) {
                continue;
            }

            $modelClass::query()->chunkById(100, function ($records) use ($fields, $dryRun, &$updated) {
                foreach ($records as $record) {
                    foreach ($fields as $field) {
                        if ($record->getRawOriginal($field) !== null) {
                            $record->{$field} = $record->{$field};
                        }
                    }

                    if (! $dryRun) {
                        $record->save();
                    }

                    $updated++;
                }
            });
        }

        $this->info(($dryRun ? 'Rows that would be processed: ' : 'Rows processed: ').$updated);

        return self::SUCCESS;
    }
}
