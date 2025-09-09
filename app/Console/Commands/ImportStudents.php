<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\StudentImportService;

class ImportStudents extends Command
{

    protected $signature = 'students:import {subdomain}';

    protected $description = 'Import students for a given school subdomain';

    public function __construct(private StudentImportService $importService)
    {
        parent::__construct();
    }

    public function handle()
    {
        $subdomain = $this->argument('subdomain');

        $this->info("Starting import for school: {$subdomain}");

        try {
            $result = $this->importService->importStudents($subdomain);

            $this->info("Imported {$result['students_count']} students.");
            $this->info("Created {$result['new_classes_count']} new classes.");
            $this->info("Updated {$result['updated_students_count']} students.");
        } catch (\Exception $e) {
            $this->error("Import failed: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
