<?php

namespace App\Filament\Actions;

use App\Models\Category;
use App\Models\County;
use App\Services\ClaudeContentService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class AiGenerateContentAction extends Action
{
    protected string $resourceType = '';

    public static function getDefaultName(): ?string
    {
        return 'ai_generate_content';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('AI Generate')
            ->icon('heroicon-m-sparkles')
            ->color('warning')
            ->visible(fn () => app(ClaudeContentService::class)->isConfigured())
            ->requiresConfirmation()
            ->modalHeading('Generate Content with AI')
            ->modalDescription('This will use Claude AI to auto-fill text and content fields based on the name, county, and category you\'ve entered. Existing text content will be overwritten.')
            ->modalSubmitActionLabel('Generate')
            ->action(function ($livewire) {
                $this->generateContent($livewire);
            });
    }

    public function resourceType(string $type): static
    {
        $this->resourceType = $type;

        return $this;
    }

    protected function generateContent($livewire): void
    {
        $data = $livewire->form->getState();

        // Determine the name field (articles use 'title', others use 'name')
        $name = $data['title'] ?? $data['name'] ?? '';

        if (empty($name)) {
            Notification::make()
                ->title('Name is required')
                ->body('Please enter a name before generating content.')
                ->danger()
                ->send();

            return;
        }

        // Resolve county and category names from IDs
        $county = '';
        if (! empty($data['county_id'])) {
            $county = County::find($data['county_id'])?->name ?? '';
        }

        $category = '';
        if (! empty($data['category_id'])) {
            $category = Category::find($data['category_id'])?->name ?? '';
        }

        $context = [
            'name' => $name,
            'county' => $county,
            'category' => $category,
            'type' => $data['type'] ?? '',
        ];

        try {
            $service = app(ClaudeContentService::class);
            $generated = $service->generate($this->resourceType, $context);

            // Fill form fields with generated data, preserving identity fields
            $livewire->form->fill(
                array_merge($data, $generated)
            );

            Notification::make()
                ->title('Content generated successfully')
                ->body('AI-generated content has been filled in. Please review before saving.')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Content generation failed')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }
}
