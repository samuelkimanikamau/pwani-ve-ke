<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                Select::make('county_id')
                    ->relationship('county', 'name'),
                Select::make('category_id')
                    ->relationship('category', 'name'),
                TextInput::make('type')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                Textarea::make('process')
                    ->columnSpanFull(),
                TextInput::make('department'),
                TextInput::make('contact_phone')
                    ->tel(),
                TextInput::make('contact_email')
                    ->email(),
                TextInput::make('url')
                    ->url(),
                TextInput::make('requirements'),
                TextInput::make('fees'),
                TextInput::make('status')
                    ->required()
                    ->default('published'),
            ]);
    }
}
