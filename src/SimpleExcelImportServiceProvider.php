<?php

namespace Naoray\SimpleExcelImport;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Naoray\SimpleExcelImport\Commands\SimpleExcelImportCommand;

class SimpleExcelImportServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('simple-excel-import')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_simple_excel_import_table')
            ->hasCommand(SimpleExcelImportCommand::class);
    }
}
