<?php

namespace App\Filament\Resources\Attractions\Pages;

use App\Filament\Actions\AiGenerateContentAction;
use App\Filament\Resources\Attractions\AttractionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAttraction extends CreateRecord
{
    protected static string $resource = AttractionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            AiGenerateContentAction::make()
                ->resourceType('attraction'),
        ];
    }
}
