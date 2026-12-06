<?php

namespace App\Filament\Resources\StatisticTaglines\Pages;

use App\Filament\Resources\StatisticTaglines\StatisticTaglineResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStatisticTagline extends CreateRecord
{
    protected static string $resource = StatisticTaglineResource::class;

    protected static bool $canCreateAnother = false;
}
