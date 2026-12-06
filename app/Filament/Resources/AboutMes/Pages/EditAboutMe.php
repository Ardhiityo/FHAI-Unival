<?php

namespace App\Filament\Resources\AboutMes\Pages;

use App\Filament\Resources\AboutMes\AboutMeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\HtmlString;

class EditAboutMe extends EditRecord
{
    protected static string $resource = AboutMeResource::class;

    public function getBreadcrumbs(): array
    {
        return [
            static::getResource()::getUrl('index') => 'About Me',

            new HtmlString($this->record->title),

            '' => 'Edit',
        ];
    }

    public function getTitle(): string|HtmlString
    {
        return new HtmlString(
            'Edit '.($this->record->title ?? '')
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
