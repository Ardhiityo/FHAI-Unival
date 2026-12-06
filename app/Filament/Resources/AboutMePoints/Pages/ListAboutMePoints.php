<?php

namespace App\Filament\Resources\AboutMePoints\Pages;

use App\Filament\Resources\AboutMePoints\AboutMePointResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAboutMePoints extends ListRecords
{
    protected static string $resource = AboutMePointResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
