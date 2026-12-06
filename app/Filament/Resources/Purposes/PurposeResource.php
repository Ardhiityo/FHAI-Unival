<?php

namespace App\Filament\Resources\Purposes;

use App\Filament\Resources\Purposes\Pages\CreatePurpose;
use App\Filament\Resources\Purposes\Pages\EditPurpose;
use App\Filament\Resources\Purposes\Pages\ListPurposes;
use App\Filament\Resources\Purposes\Pages\ViewPurpose;
use App\Filament\Resources\Purposes\Schemas\PurposeForm;
use App\Filament\Resources\Purposes\Schemas\PurposeInfolist;
use App\Filament\Resources\Purposes\Tables\PurposesTable;
use App\Models\Purpose;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PurposeResource extends Resource
{
    protected static ?string $model = Purpose::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::QueueList;

    protected static ?string $recordTitleAttribute = 'purpose';

    protected static string|UnitEnum|null $navigationGroup = 'Vision & Missions';

    public static function form(Schema $schema): Schema
    {
        return PurposeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PurposeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PurposesTable::configure($table);
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'admin';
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
            'index' => ListPurposes::route('/'),
            'create' => CreatePurpose::route('/create'),
            'view' => ViewPurpose::route('/{record}'),
            'edit' => EditPurpose::route('/{record}/edit'),
        ];
    }
}
