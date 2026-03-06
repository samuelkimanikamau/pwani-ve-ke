<?php

namespace App\Filament\Resources\Counties\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CountyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('County Overview')
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        ImageEntry::make('image')
                            ->hiddenLabel()
                            ->height(200)
                            ->columnSpanFull(),
                        TextEntry::make('name')
                            ->weight('bold')
                            ->size('lg'),
                        TextEntry::make('county_code')
                            ->label('Code')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('capital')
                            ->placeholder('-'),
                        TextEntry::make('description')
                            ->columnSpanFull()
                            ->placeholder('-'),
                    ]),

                Grid::make(3)->columnSpanFull()->schema([
                    Section::make('Demographics')
                        ->columnSpan(2)
                        ->columns(2)
                        ->schema([
                            TextEntry::make('population')
                                ->numeric()
                                ->placeholder('-'),
                            TextEntry::make('area_sq_km')
                                ->numeric()
                                ->label('Area (km²)')
                                ->placeholder('-'),
                            TextEntry::make('governor')
                                ->placeholder('-'),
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

                Section::make('Coordinates')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('latitude')
                            ->placeholder('-'),
                        TextEntry::make('longitude')
                            ->placeholder('-'),
                    ])
                    ->collapsible(),

                Section::make('Media')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('coat_of_arms')
                            ->label('Coat of Arms')
                            ->height(100)
                            ->placeholder('-'),
                    ])
                    ->collapsible(),
            ]);
    }
}
