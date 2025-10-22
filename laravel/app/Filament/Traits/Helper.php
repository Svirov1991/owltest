<?php
namespace App\Filament\Traits;

use Illuminate\Support\Str;
trait Helper
{

    public static function createName( string $label ): string
    {
        return Str::slug($label);
    }

}
