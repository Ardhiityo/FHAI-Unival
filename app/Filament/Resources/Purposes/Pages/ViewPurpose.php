<?php

namespace App\Filament\Resources\Purposes\Pages;

use App\Filament\Resources\Purposes\PurposeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPurpose extends ViewRecord
{
    protected static string $resource = PurposeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
