<?php

namespace App\Filament\Resources\AboutMes\Schemas;

use Filament\Forms\Components\FileUpload;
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
                FileUpload::make('image_url')
                    ->image()
                    ->required()
                    ->directory('about_me')
                    ->disk('public')
                    ->visibility('public')
                    ->openable()
                    ->columnSpanFull()
                    ->maxSize(1024)
                    ->hint('Image files only. Maximum size: 1MB'),
            ]);
    }
}
