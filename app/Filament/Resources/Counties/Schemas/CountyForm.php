<?php

namespace App\Filament\Resources\Counties\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CountyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Basic Information')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('county_code')
                            ->required()
                            ->numeric()
                            ->label('County Code'),
                        TextInput::make('capital'),
                        Textarea::make('description')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Status')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_active')
                            ->default(true)
                            ->required(),
                    ]),

                Section::make('Demographics')
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('population')
                            ->numeric(),
                        TextInput::make('area_sq_km')
                            ->numeric()
                            ->label('Area (km²)'),
                        TextInput::make('governor'),
                    ]),

                Section::make('Geo Coordinates')
                    ->columnSpan(1)
                    ->columns(2)
                    ->schema([
                        TextInput::make('latitude')
                            ->numeric()
                            ->step(0.0000001),
                        TextInput::make('longitude')
                            ->numeric()
                            ->step(0.0000001),
                    ]),

                Section::make('Media')
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('image')
                            ->label('Image URL')
                            ->url()
                            ->suffixIcon('heroicon-m-photo'),
                        TextInput::make('coat_of_arms')
                            ->label('Coat of Arms URL')
                            ->url(),
                    ]),
            ]);
    }
}
