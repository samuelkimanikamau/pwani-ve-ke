<?php

namespace App\Filament\Resources\Accommodations\Pages;

use App\Filament\Actions\AiGenerateContentAction;
use App\Filament\Resources\Accommodations\AccommodationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAccommodation extends CreateRecord
{
    protected static string $resource = AccommodationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            AiGenerateContentAction::make()
                ->resourceType('accommodation'),
        ];
    }
}
