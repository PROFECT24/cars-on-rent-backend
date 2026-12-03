<?php

namespace App\Console\Commands;

use App\Services\Imports\PreviousContentImporter;
use Illuminate\Console\Command;

class ImportPreviousContent extends Command
{
    protected $signature = 'cms:import-previous';
    protected $description = 'Import the local Previous reference content into the CMS without duplicating records.';

    public function handle(PreviousContentImporter $importer): int
    {
        $report = $importer->import();
        foreach ($report as $name => $count) $this->line("{$name}: {$count}");
        $this->info('Previous content import completed.');
        return self::SUCCESS;
    }
}
