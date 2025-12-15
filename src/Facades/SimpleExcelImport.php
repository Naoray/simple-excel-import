<?php

namespace Naoray\SimpleExcelImport\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Naoray\SimpleExcelImport\SimpleExcelImport
 */
class SimpleExcelImport extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Naoray\SimpleExcelImport\SimpleExcelImport::class;
    }
}
