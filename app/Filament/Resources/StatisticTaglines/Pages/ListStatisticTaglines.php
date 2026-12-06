<?php

namespace App\Filament\Resources\StatisticTaglines\Pages;

use App\Filament\Resources\StatisticTaglines\StatisticTaglineResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStatisticTaglines extends ListRecords
{
    protected static string $resource = StatisticTaglineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
