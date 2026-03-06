<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class EventForm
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
                        Select::make('county_id')
                            ->relationship('county', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('category_id')
                            ->relationship('category', 'name', fn ($query) => $query->where('type', 'event'))
                            ->searchable()
                            ->preload(),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->toolbarButtons(['bold', 'italic', 'link', 'orderedList', 'bulletList', 'h2', 'h3', 'blockquote'])
                            ->columnSpanFull(),
                    ]),

                Section::make('Status')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'pending' => 'Pending',
                                'published' => 'Published',
                            ])
                            ->default('published')
                            ->required(),
                        Toggle::make('is_featured')
                            ->helperText('Show on homepage'),
                        Toggle::make('is_recurring'),
                        TextInput::make('recurrence_rule')
                            ->placeholder('e.g. Every first Saturday'),
                    ]),

                Section::make('Date & Time')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        DateTimePicker::make('starts_at')
                            ->required()
                            ->native(false),
                        DateTimePicker::make('ends_at')
                            ->native(false),
                    ]),

                Section::make('Tickets')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_free')
                            ->label('Free Event')
                            ->reactive(),
                        TextInput::make('ticket_price')
                            ->numeric()
                            ->prefix('KES')
                            ->hidden(fn ($get) => $get('is_free')),
                        TextInput::make('ticket_url')
                            ->url()
                            ->label('Ticket URL'),
                    ]),

                Section::make('Venue & Location')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('venue'),
                        TextInput::make('address'),
                        TextInput::make('latitude')
                            ->numeric()
                            ->step(0.0000001),
                        TextInput::make('longitude')
                            ->numeric()
                            ->step(0.0000001),
                    ]),

                Section::make('Organizer')
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('organizer')
                            ->label('Organizer Name'),
                        TextInput::make('organizer_phone')
                            ->tel(),
                        TextInput::make('organizer_email')
                            ->email(),
                    ]),

                Section::make('Media')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Featured Image')
                            ->image()
                            ->directory('event-images')
                            ->disk('public')
                            ->imageEditor()
                            ->columnSpanFull(),
                        FileUpload::make('gallery')
                            ->label('Gallery')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->directory('event-gallery')
                            ->disk('public')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
