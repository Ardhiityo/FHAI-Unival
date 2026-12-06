<?php

namespace App\Filament\Resources\HeroSections\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HeroSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                RichEditor::make('tagline')
                    ->columnSpanFull()
                    ->required(),
                RichEditor::make('tagline_description')
                    ->columnSpanFull()
                    ->required(),
                TextInput::make('accreditation')
                    ->columnSpanFull()
                    ->required(),
                TextInput::make('total_industry_partner')
                    ->integer()
                    ->columnSpanFull()
                    ->required(),
                TextInput::make('total_number_of_graduate')
                    ->integer()
                    ->columnSpanFull()
                    ->required(),
                FileUpload::make('image_url')
                    ->image()
                    ->required()
                    ->directory('hero_sections')
                    ->disk('public')
                    ->visibility('public')
                    ->openable()
                    ->columnSpanFull()
                    ->maxSize(1024)
                    ->hint('Image files only. Maximum size: 1MB'),
                TextInput::make('image_caption')
                    ->columnSpanFull()
                    ->required(),
                RichEditor::make('image_caption_description')
                    ->columnSpanFull()
                    ->required(),
                RichEditor::make('image_tagline_circle')
                    ->columnSpanFull()
                    ->required(),
                RichEditor::make('image_tagline_box')
                    ->columnSpanFull()
                    ->required(),
                RichEditor::make('hero_bottom_tagline')
                    ->columnSpanFull()
                    ->required(),
            ]);
    }
}
