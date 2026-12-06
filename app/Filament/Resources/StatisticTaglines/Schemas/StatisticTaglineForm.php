<?php

namespace App\Filament\Resources\StatisticTaglines\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;

class StatisticTaglineForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                RichEditor::make('tagline')
                    ->columnSpanFull()
                    ->required(),
            ]);
    }
}
