<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Actions\AiGenerateContentAction;
use App\Filament\Resources\Articles\ArticleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            AiGenerateContentAction::make()
                ->resourceType('article'),
        ];
    }
}
