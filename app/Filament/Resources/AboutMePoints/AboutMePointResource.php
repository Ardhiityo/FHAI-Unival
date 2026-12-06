<?php

namespace App\Filament\Resources\AboutMePoints;

use App\Filament\Resources\AboutMePoints\Pages\CreateAboutMePoint;
use App\Filament\Resources\AboutMePoints\Pages\EditAboutMePoint;
use App\Filament\Resources\AboutMePoints\Pages\ListAboutMePoints;
use App\Filament\Resources\AboutMePoints\Pages\ViewAboutMePoint;
use App\Filament\Resources\AboutMePoints\Schemas\AboutMePointForm;
use App\Filament\Resources\AboutMePoints\Schemas\AboutMePointInfolist;
use App\Filament\Resources\AboutMePoints\Tables\AboutMePointsTable;
use App\Models\AboutMePoint;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AboutMePointResource extends Resource
{
    protected static ?string $model = AboutMePoint::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ListBullet;

    protected static ?string $recordTitleAttribute = 'point';

    protected static string|UnitEnum|null $navigationGroup = 'About Me';

    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function form(Schema $schema): Schema
    {
        return AboutMePointForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AboutMePointInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AboutMePointsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAboutMePoints::route('/'),
            'create' => CreateAboutMePoint::route('/create'),
            'view' => ViewAboutMePoint::route('/{record}'),
            'edit' => EditAboutMePoint::route('/{record}/edit'),
        ];
    }
}
