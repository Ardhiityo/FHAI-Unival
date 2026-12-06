<?php

namespace App\Filament\Resources\AboutMePoints\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AboutMePointForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('point')
                    ->required(),
            ]);
    }
}
