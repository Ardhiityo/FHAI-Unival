<?php

namespace App\Filament\Resources\AboutMes\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;

class AboutMeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                RichEditor::make('title')
                    ->columnSpanFull()
                    ->required(),
                RichEditor::make('description')
                    ->columnSpanFull()
                    ->required(),
            ]);
    }
}
