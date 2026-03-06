<?php

namespace App\Filament\Resources\Accommodations\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AccommodationForm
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
                            ->relationship('category', 'name', fn ($query) => $query->where('type', 'accommodation'))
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
                        TextInput::make('views_count')
                            ->numeric()
                            ->default(0)
                            ->disabled()
                            ->dehydrated(),
                    ]),

                Section::make('Pricing & Details')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('price_from')
                                ->numeric()
                                ->prefix('KES')
                                ->label('Price From'),
                            TextInput::make('price_to')
                                ->numeric()
                                ->prefix('KES')
                                ->label('Price To'),
                            TextInput::make('price_currency')
                                ->default('KES')
                                ->maxLength(3),
                        ]),
                        Select::make('star_rating')
                            ->options([
                                1 => '1 Star',
                                2 => '2 Stars',
                                3 => '3 Stars',
                                4 => '4 Stars',
                                5 => '5 Stars',
                            ]),
                        TextInput::make('rooms_count')
                            ->numeric()
                            ->label('Number of Rooms'),
                        TextInput::make('booking_url')
                            ->url()
                            ->label('Booking URL')
                            ->columnSpanFull(),
                        TagsInput::make('amenities')
                            ->placeholder('Add amenity...')
                            ->suggestions(['WiFi', 'Pool', 'Restaurant', 'Bar', 'Spa', 'Gym', 'Parking', 'Air Conditioning', 'Room Service', 'Beach Access', 'Airport Shuttle'])
                            ->columnSpanFull(),
                    ]),

                Section::make('Location & Contact')
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('address'),
                        TextInput::make('latitude')
                            ->numeric()
                            ->step(0.0000001),
                        TextInput::make('longitude')
                            ->numeric()
                            ->step(0.0000001),
                        TextInput::make('phone')
                            ->tel(),
                        TextInput::make('email')
                            ->email(),
                        TextInput::make('website')
                            ->url(),
                    ]),

                Section::make('Media')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Featured Image')
                            ->image()
                            ->directory('accommodation-images')
                            ->disk('public')
                            ->imageEditor()
                            ->columnSpanFull(),
                        FileUpload::make('gallery')
                            ->label('Gallery')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->directory('accommodation-gallery')
                            ->disk('public')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
