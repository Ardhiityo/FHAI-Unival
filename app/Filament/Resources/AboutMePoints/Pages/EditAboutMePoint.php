<?php

namespace App\Filament\Resources\AboutMePoints\Pages;

use App\Filament\Resources\AboutMePoints\AboutMePointResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAboutMePoint extends EditRecord
{
    protected static string $resource = AboutMePointResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
