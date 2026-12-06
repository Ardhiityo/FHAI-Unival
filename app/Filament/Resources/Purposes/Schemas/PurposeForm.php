<?php

namespace App\Filament\Resources\Purposes\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;

class PurposeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                RichEditor::make('purpose')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
