<?php

namespace App\Filament\Resources\NewsSections\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class NewsSectionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('slug'),
                TextEntry::make('description')
                    ->html()
                    ->columnSpanFull(),
                TextEntry::make('is_public')
                    ->label('Status')
                    ->formatStateUsing(fn (bool $state) => $state ? 'Publish' : 'Draft')
                    ->badge()
                    ->color(fn (bool $state) => $state ? 'success' : 'gray'),
                TextEntry::make('date')
                    ->date(),
                ImageEntry::make('image_url')
                    ->placeholder('-')
                    ->disk('public')
                    ->visibility('public'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
