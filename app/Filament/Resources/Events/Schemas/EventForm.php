<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EventForm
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
                    ->relationship('county', 'name')
                    ->required(),
                Select::make('category_id')
                    ->relationship('category', 'name'),
                Textarea::make('description')
                    ->columnSpanFull(),
                Textarea::make('content')
                    ->columnSpanFull(),
                TextInput::make('venue'),
                TextInput::make('address'),
                TextInput::make('latitude')
                    ->numeric(),
                TextInput::make('longitude')
                    ->numeric(),
                DateTimePicker::make('starts_at')
                    ->required(),
                DateTimePicker::make('ends_at'),
                Toggle::make('is_free')
                    ->required(),
                TextInput::make('ticket_price')
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('ticket_url')
                    ->url(),
                TextInput::make('organizer'),
                TextInput::make('organizer_phone')
                    ->tel(),
                TextInput::make('organizer_email')
                    ->email(),
                FileUpload::make('image')
                    ->image(),
                TextInput::make('gallery'),
                Toggle::make('is_featured')
                    ->required(),
                Toggle::make('is_recurring')
                    ->required(),
                TextInput::make('recurrence_rule'),
                TextInput::make('status')
                    ->required()
                    ->default('published'),
            ]);
    }
}
