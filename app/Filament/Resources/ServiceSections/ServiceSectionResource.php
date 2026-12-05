<?php

namespace App\Filament\Resources\ServiceSections;

use App\Filament\Resources\ServiceSections\Pages\CreateServiceSection;
use App\Filament\Resources\ServiceSections\Pages\EditServiceSection;
use App\Filament\Resources\ServiceSections\Pages\ListServiceSections;
use App\Filament\Resources\ServiceSections\Pages\ViewServiceSection;
use App\Filament\Resources\ServiceSections\Schemas\ServiceSectionForm;
use App\Filament\Resources\ServiceSections\Schemas\ServiceSectionInfolist;
use App\Filament\Resources\ServiceSections\Tables\ServiceSectionsTable;
use App\Models\ServiceSection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ServiceSectionResource extends Resource
{
    protected static ?string $model = ServiceSection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::PresentationChartBar;

    protected static ?string $recordTitleAttribute = 'title';

    protected static string|UnitEnum|null $navigationGroup = 'Content Sections';

    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function form(Schema $schema): Schema
    {
        return ServiceSectionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ServiceSectionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ServiceSectionsTable::configure($table);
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
            'index' => ListServiceSections::route('/'),
            'create' => CreateServiceSection::route('/create'),
            'view' => ViewServiceSection::route('/{record}'),
            'edit' => EditServiceSection::route('/{record}/edit'),
        ];
    }
}
