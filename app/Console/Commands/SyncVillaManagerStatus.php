<?php

namespace App\Console\Commands;

use App\Services\VillaManager\VillaManagerService;
use Illuminate\Console\Command;

class SyncVillaManagerStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'villa-managers:sync-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize villa manager duty status';

    public function handle(VillaManagerService $service): int
    {
        $updated = $service->syncStatus();

        $this->info(
            "Villa manager status synchronized. Updated: {$updated}"
        );

        return self::SUCCESS;
    }
}
