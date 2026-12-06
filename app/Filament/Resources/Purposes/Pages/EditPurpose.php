<?php

namespace App\Filament\Resources\Purposes\Pages;

use App\Filament\Resources\Purposes\PurposeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\HtmlString;

class EditPurpose extends EditRecord
{
    protected static string $resource = PurposeResource::class;

    public function getBreadcrumbs(): array
    {
        return [
            static::getResource()::getUrl('index') => 'Purpose',

            new HtmlString($this->record->purpose),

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
