<?php

namespace App\Console\Commands;

use App\Services\AlurAspirasi;
use Illuminate\Console\Command;

class PeriksaSlaCommand extends Command
{
    protected $signature = 'aspirasi:periksa-sla';

    protected $description = 'Eskalasi aspirasi yang melewati tenggat SLA dan tutup otomatis aspirasi selesai yang tidak dikonfirmasi';

    public function handle(AlurAspirasi $alur): int
    {
        [$e, $t] = $alur->periksaSla();
        $this->info("{$e} aspirasi dieskalasi, {$t} aspirasi ditutup otomatis.");

        return self::SUCCESS;
    }
}
