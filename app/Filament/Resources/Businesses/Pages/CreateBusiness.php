<?php

namespace App\Filament\Resources\Businesses\Pages;

use App\Filament\Actions\AiGenerateContentAction;
use App\Filament\Resources\Businesses\BusinessResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBusiness extends CreateRecord
{
    protected static string $resource = BusinessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            AiGenerateContentAction::make()
                ->resourceType('business'),
        ];
    }
}
