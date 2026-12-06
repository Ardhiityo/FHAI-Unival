<?php

namespace App\Filament\Resources\StatisticTaglines\Pages;

use App\Filament\Resources\StatisticTaglines\StatisticTaglineResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\HtmlString;

class EditStatisticTagline extends EditRecord
{
    protected static string $resource = StatisticTaglineResource::class;

    public function getBreadcrumbs(): array
    {
        return [
            static::getResource()::getUrl('index') => 'Statistic Taglines',

            new HtmlString($this->record->tagline),

            '' => 'Edit',
        ];
    }

    public function getTitle(): string|HtmlString
    {
        return new HtmlString(
            'Edit '.($this->record->tagline ?? '')
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
