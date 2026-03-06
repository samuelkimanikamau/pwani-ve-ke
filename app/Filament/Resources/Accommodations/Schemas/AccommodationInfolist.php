<?php

namespace App\Filament\Resources\Accommodations\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AccommodationInfolist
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
                            TextEntry::make('star_rating')
                                ->formatStateUsing(fn (?int $state) => $state ? str_repeat('★', $state) : '-')
                                ->color('warning')
                                ->label('Stars'),
                            TextEntry::make('status')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'published' => 'success',
                                    'pending' => 'warning',
                                    default => 'gray',
                                }),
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

                // Pricing & Amenities
                Grid::make(2)->columnSpanFull()->schema([
                    Section::make('Pricing & Rooms')
                        ->icon('heroicon-o-banknotes')
                        ->columns(2)
                        ->schema([
                            TextEntry::make('price_from')
                                ->money('KES')
                                ->label('Price From')
                                ->placeholder('-'),
                            TextEntry::make('price_to')
                                ->money('KES')
                                ->label('Price To')
                                ->placeholder('-'),
                            TextEntry::make('rooms_count')
                                ->label('Rooms')
                                ->placeholder('-'),
                            TextEntry::make('booking_url')
                                ->label('Booking URL')
                                ->url(fn ($state) => $state)
                                ->openUrlInNewTab()
                                ->copyable()
                                ->placeholder('-'),
                        ]),

                    Section::make('Amenities')
                        ->icon('heroicon-o-sparkles')
                        ->schema([
                            TextEntry::make('amenities')
                                ->badge()
                                ->separator(',')
                                ->placeholder('None listed'),
                        ]),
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
