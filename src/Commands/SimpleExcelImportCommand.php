<?php

namespace Naoray\SimpleExcelImport\Commands;

use Illuminate\Console\Command;

class SimpleExcelImportCommand extends Command
{
    public $signature = 'simple-excel-import';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
