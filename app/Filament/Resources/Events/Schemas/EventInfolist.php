<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventInfolist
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
                            IconEntry::make('is_free')
                                ->boolean()
                                ->label('Free Event'),
                            IconEntry::make('is_recurring')
                                ->boolean()
                                ->label('Recurring'),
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

                // Schedule & Tickets
                Grid::make(2)->columnSpanFull()->schema([
                    Section::make('Schedule')
                        ->icon('heroicon-o-calendar-days')
                        ->columns(2)
                        ->schema([
                            TextEntry::make('starts_at')
                                ->dateTime('l, F j, Y g:i A')
                                ->label('Start'),
                            TextEntry::make('ends_at')
                                ->dateTime('l, F j, Y g:i A')
                                ->label('End')
                                ->placeholder('-'),
                            IconEntry::make('is_recurring')
                                ->boolean()
                                ->label('Recurring'),
                            TextEntry::make('recurrence_rule')
                                ->placeholder('-'),
                        ]),

                    Section::make('Tickets')
                        ->icon('heroicon-o-ticket')
                        ->schema([
                            IconEntry::make('is_free')
                                ->boolean()
                                ->label('Free Event'),
                            TextEntry::make('ticket_price')
                                ->money('KES')
                                ->placeholder('-'),
                            TextEntry::make('ticket_url')
                                ->label('Ticket URL')
                                ->url(fn ($state) => $state)
                                ->openUrlInNewTab()
                                ->copyable()
                                ->placeholder('-'),
                        ]),
                ]),

                // Venue & Organizer
                Grid::make(2)->columnSpanFull()->schema([
                    Section::make('Venue & Location')
                        ->icon('heroicon-o-map-pin')
                        ->columns(2)
                        ->schema([
                            TextEntry::make('venue')
                                ->placeholder('-'),
                            TextEntry::make('address')
                                ->placeholder('-'),
                            TextEntry::make('latitude')->placeholder('-'),
                            TextEntry::make('longitude')->placeholder('-'),
                        ]),

                    Section::make('Organizer')
                        ->icon('heroicon-o-user-group')
                        ->schema([
                            TextEntry::make('organizer')
                                ->placeholder('-'),
                            TextEntry::make('organizer_phone')
                                ->copyable()
                                ->placeholder('-'),
                            TextEntry::make('organizer_email')
                                ->copyable()
                                ->placeholder('-'),
                        ]),
                ]),
            ]);
    }
}
