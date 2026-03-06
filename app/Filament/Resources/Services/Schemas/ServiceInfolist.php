<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ServiceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Service Overview
                Section::make('Service Overview')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        TextEntry::make('name')
                            ->weight('bold')
                            ->size('lg')
                            ->columnSpanFull(),
                        TextEntry::make('county.name')
                            ->label('County')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('category.name')
                            ->label('Category')
                            ->placeholder('-'),
                        TextEntry::make('type')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'government' => 'primary',
                                'healthcare' => 'danger',
                                'education' => 'info',
                                'utility' => 'warning',
                                'transport' => 'success',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state) => ucfirst($state)),
                        TextEntry::make('department')
                            ->placeholder('-'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'published' => 'success',
                                'pending' => 'warning',
                                default => 'gray',
                            }),
                        TextEntry::make('slug')
                            ->copyable()
                            ->color('gray'),
                    ]),

                // Description
                Section::make('Description')
                    ->icon('heroicon-o-document-text')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('description')
                            ->hiddenLabel()
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),

                // Application Process
                Section::make('Application Process')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('process')
                            ->hiddenLabel()
                            ->html()
                            ->prose()
                            ->columnSpanFull()
                            ->placeholder('-'),
                    ]),

                // Requirements & Fees
                Grid::make(2)->columnSpanFull()->schema([
                    Section::make('Requirements')
                        ->icon('heroicon-o-check-badge')
                        ->schema([
                            TextEntry::make('requirements')
                                ->hiddenLabel()
                                ->badge()
                                ->placeholder('None listed'),
                        ]),

                    Section::make('Fees')
                        ->icon('heroicon-o-banknotes')
                        ->schema([
                            TextEntry::make('fees')
                                ->hiddenLabel()
                                ->formatStateUsing(function ($state) {
                                    if (empty($state) || !is_array($state)) {
                                        return 'None listed';
                                    }
                                    return collect($state)->map(fn ($fee) => ($fee['name'] ?? '') . ': KES ' . number_format($fee['amount'] ?? 0))->join(', ');
                                })
                                ->placeholder('None listed'),
                        ]),
                ]),

                // Contact
                Section::make('Contact')
                    ->icon('heroicon-o-phone')
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        TextEntry::make('contact_phone')
                            ->label('Phone')
                            ->copyable()
                            ->placeholder('-'),
                        TextEntry::make('contact_email')
                            ->label('Email')
                            ->copyable()
                            ->placeholder('-'),
                        TextEntry::make('url')
                            ->label('Website')
                            ->url(fn ($state) => $state)
                            ->openUrlInNewTab()
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
