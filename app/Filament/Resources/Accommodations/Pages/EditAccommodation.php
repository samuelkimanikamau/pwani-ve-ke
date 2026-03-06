<?php

namespace App\Filament\Resources\Accommodations\Pages;

use App\Filament\Actions\AiGenerateContentAction;
use App\Filament\Resources\Accommodations\AccommodationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAccommodation extends EditRecord
{
    protected static string $resource = AccommodationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            AiGenerateContentAction::make()
                ->resourceType('accommodation'),
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
