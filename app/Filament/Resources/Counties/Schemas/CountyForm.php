<?php

namespace App\Filament\Resources\Counties\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CountyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('county_code')
                    ->required()
                    ->numeric(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('capital'),
                TextInput::make('area_sq_km')
                    ->numeric(),
                TextInput::make('population')
                    ->numeric(),
                TextInput::make('governor'),
                TextInput::make('latitude')
                    ->numeric(),
                TextInput::make('longitude')
                    ->numeric(),
                FileUpload::make('image')
                    ->image(),
                TextInput::make('coat_of_arms'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
