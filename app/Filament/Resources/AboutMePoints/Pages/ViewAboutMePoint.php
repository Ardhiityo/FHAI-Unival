<?php

namespace App\Filament\Resources\AboutMePoints\Pages;

use App\Filament\Resources\AboutMePoints\AboutMePointResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAboutMePoint extends ViewRecord
{
    protected static string $resource = AboutMePointResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
