<?php

namespace App\Filament\Resources\Attractions\Pages;

use App\Filament\Actions\AiGenerateContentAction;
use App\Filament\Resources\Attractions\AttractionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAttraction extends EditRecord
{
    protected static string $resource = AttractionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            AiGenerateContentAction::make()
                ->resourceType('attraction'),
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
