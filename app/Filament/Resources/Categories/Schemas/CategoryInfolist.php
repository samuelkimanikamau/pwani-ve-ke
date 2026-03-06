<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Category Details')
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        TextEntry::make('name')
                            ->weight('bold')
                            ->size('lg'),
                        TextEntry::make('type')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'attraction' => 'success',
                                'business' => 'primary',
                                'accommodation' => 'info',
                                'event' => 'warning',
                                'article' => 'gray',
                                'institution' => 'purple',
                                'service' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state) => ucfirst($state)),
                        TextEntry::make('parent.name')
                            ->label('Parent Category')
                            ->placeholder('None (Top Level)'),
                        TextEntry::make('description')
                            ->columnSpanFull()
                            ->placeholder('-'),
                    ]),

                Grid::make(3)->columnSpanFull()->schema([
                    Section::make('Settings')
                        ->columnSpan(2)
                        ->columns(2)
                        ->schema([
                            TextEntry::make('slug'),
                            TextEntry::make('icon')
                                ->placeholder('-'),
                            TextEntry::make('sort_order')
                                ->numeric()
                                ->label('Sort Order'),
                        ]),

                    Section::make('Status')
                        ->columnSpan(1)
                        ->schema([
                            IconEntry::make('is_active')
                                ->boolean()
                                ->label('Active'),
                            TextEntry::make('created_at')
                                ->dateTime('M d, Y H:i'),
                        ]),
                ]),
            ]);
    }
}
