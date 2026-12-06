<?php

namespace App\Filament\Resources\StatisticTaglines;

use App\Filament\Resources\StatisticTaglines\Pages\CreateStatisticTagline;
use App\Filament\Resources\StatisticTaglines\Pages\EditStatisticTagline;
use App\Filament\Resources\StatisticTaglines\Pages\ListStatisticTaglines;
use App\Filament\Resources\StatisticTaglines\Schemas\StatisticTaglineForm;
use App\Filament\Resources\StatisticTaglines\Tables\StatisticTaglinesTable;
use App\Models\StatisticTagline;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StatisticTaglineResource extends Resource
{
    protected static ?string $model = StatisticTagline::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Bars2;

    protected static ?string $recordTitleAttribute = 'tagline';

    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    protected static string|UnitEnum|null $navigationGroup = 'Content Sections';

    public static function form(Schema $schema): Schema
    {
        return StatisticTaglineForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StatisticTaglinesTable::configure($table);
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
            'index' => ListStatisticTaglines::route('/'),
            'create' => CreateStatisticTagline::route('/create'),
            'edit' => EditStatisticTagline::route('/{record}/edit'),
        ];
    }
}
