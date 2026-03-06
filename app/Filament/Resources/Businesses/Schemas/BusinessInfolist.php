<?php

namespace App\Filament\Resources\Businesses\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BusinessInfolist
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
                            TextEntry::make('listing_tier')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'premium' => 'warning',
                                    'basic' => 'info',
                                    default => 'gray',
                                })
                                ->formatStateUsing(fn (string $state) => ucfirst($state)),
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
                            IconEntry::make('is_featured')
                                ->boolean()
                                ->label('Featured'),
                            TextEntry::make('views_count')
                                ->numeric()
                                ->label('Views'),
                        ]),

                    Section::make()
                        ->columnSpan(1)
                        ->schema([
                            ImageEntry::make('image')
                                ->hiddenLabel()
                                ->height(300)
                                ->columnSpanFull(),
                            ImageEntry::make('gallery')
                                ->hiddenLabel()
                                ->stacked()
                                ->limit(6)
                                ->circular(false)
                                ->height(80)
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
                        TextEntry::make('content')
                            ->hiddenLabel()
                            ->html()
                            ->prose()
                            ->columnSpanFull()
                            ->placeholder('-'),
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

                // Business Details
                Section::make('Business Details')
                    ->icon('heroicon-o-briefcase')
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        TextEntry::make('registration_number')
                            ->label('Reg. Number')
                            ->copyable()
                            ->placeholder('-'),
                        TextEntry::make('size')
                            ->formatStateUsing(fn (?string $state) => $state ? ucfirst($state) : '-')
                            ->placeholder('-'),
                        TextEntry::make('listing_tier')
                            ->label('Tier')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'premium' => 'warning',
                                'basic' => 'info',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state) => ucfirst($state)),
                    ]),

                // Opening Hours
                Section::make('Opening Hours')
                    ->icon('heroicon-o-clock')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        KeyValueEntry::make('opening_hours')
                            ->hiddenLabel()
                            ->placeholder('No hours set'),
                    ]),
            ]);
    }
}
