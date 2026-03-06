<?php

namespace App\Filament\Resources\Institutions\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InstitutionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Hero Area
                Grid::make(2)->columnSpanFull()->schema([
                    Section::make('Quick Facts')
                        ->icon('heroicon-o-bolt')
                        ->compact()
                        ->columnSpan(1)
                        ->columns(2)
                        ->schema([
                            TextEntry::make('name')
                                ->weight('bold')
                                ->size('lg'),
                            TextEntry::make('slug')
                                ->copyable()
                                ->color('gray'),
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
                                    'university' => 'purple',
                                    'school' => 'info',
                                    'tvet' => 'warning',
                                    'hospital' => 'danger',
                                    'library' => 'success',
                                    'museum' => 'gray',
                                    default => 'gray',
                                })
                                ->formatStateUsing(fn (string $state) => strtoupper($state === 'tvet' ? $state : ucfirst($state))),
                            TextEntry::make('status')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'published' => 'success',
                                    'pending' => 'warning',
                                    default => 'gray',
                                }),
                            IconEntry::make('is_verified')
                                ->boolean()
                                ->label('Verified'),
                        ]),

                    Section::make()
                        ->columnSpan(1)
                        ->schema([
                            ImageEntry::make('image')
                                ->hiddenLabel()
                                ->height(300)
                                ->columnSpanFull(),
                        ]),
                ]),

                // About
                Section::make('About')
                    ->icon('heroicon-o-document-text')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('description')
                            ->hiddenLabel()
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),

                // Location & Contact
                Section::make('Location & Contact')
                    ->icon('heroicon-o-map-pin')
                    ->columnSpanFull()
                    ->columns(4)
                    ->schema([
                        TextEntry::make('address')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('phone')
                            ->copyable()
                            ->placeholder('-'),
                        TextEntry::make('email')
                            ->copyable()
                            ->placeholder('-'),
                        TextEntry::make('website')
                            ->url(fn ($state) => $state)
                            ->openUrlInNewTab()
                            ->placeholder('-'),
                        TextEntry::make('latitude')->placeholder('-'),
                        TextEntry::make('longitude')->placeholder('-'),
                    ]),
            ]);
    }
}
