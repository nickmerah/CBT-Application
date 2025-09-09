<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SchoolImportService;

class ImportSchools extends Command
{
    protected $signature = 'schools:import';

    protected $description = 'Import schools and create admin users if not exist';

    public function __construct(private SchoolImportService $importService)
    {
        parent::__construct();
    }

    public function handle()
    {
        try {
            $result = $this->importService->import();

            $this->info("Imported/Updated {$result['schools_count']} schools.");
            $this->info("Created {$result['new_users_count']} new admin users.");
        } catch (\Exception $e) {
            $this->error("Import failed: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
