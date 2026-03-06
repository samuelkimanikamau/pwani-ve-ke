<?php

namespace App\Filament\Resources\Institutions\Pages;

use App\Filament\Actions\AiGenerateContentAction;
use App\Filament\Resources\Institutions\InstitutionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInstitution extends CreateRecord
{
    protected static string $resource = InstitutionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            AiGenerateContentAction::make()
                ->resourceType('institution'),
        ];
    }
}
