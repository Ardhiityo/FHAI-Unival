<?php

namespace App\Filament\Resources\AboutMePoints\Pages;

use App\Filament\Resources\AboutMePoints\AboutMePointResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAboutMePoint extends CreateRecord
{
    protected static string $resource = AboutMePointResource::class;

    protected static bool $canCreateAnother = false;
}
