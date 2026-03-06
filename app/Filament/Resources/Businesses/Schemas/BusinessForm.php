<?php

namespace App\Filament\Resources\Businesses\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BusinessForm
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
                            ->relationship('category', 'name', fn ($query) => $query->where('type', 'business'))
                            ->searchable()
                            ->preload(),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->toolbarButtons(['bold', 'italic', 'link', 'orderedList', 'bulletList', 'h2', 'h3', 'blockquote'])
                            ->columnSpanFull(),
                    ]),

                Section::make('Status & Listing')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'published' => 'Published',
                            ])
                            ->default('pending')
                            ->required(),
                        Select::make('listing_tier')
                            ->options([
                                'free' => 'Free',
                                'basic' => 'Basic',
                                'premium' => 'Premium',
                            ])
                            ->default('free')
                            ->required(),
                        Select::make('size')
                            ->options([
                                'micro' => 'Micro',
                                'small' => 'Small',
                                'medium' => 'Medium',
                                'large' => 'Large',
                            ]),
                        TextInput::make('registration_number')
                            ->label('Reg. Number'),
                        Toggle::make('is_verified'),
                        Toggle::make('is_featured')
                            ->helperText('Show on homepage'),
                        TextInput::make('views_count')
                            ->numeric()
                            ->default(0)
                            ->disabled()
                            ->dehydrated(),
                    ]),

                Section::make('Location & Contact')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('address')
                            ->columnSpanFull(),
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
                            ->url()
                            ->columnSpanFull(),
                    ]),

                Section::make('Opening Hours')
                    ->columnSpan(1)
                    ->schema([
                        KeyValue::make('opening_hours')
                            ->keyLabel('Day')
                            ->valueLabel('Hours')
                            ->reorderable(),
                    ]),

                Section::make('Media')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Featured Image')
                            ->image()
                            ->directory('business-images')
                            ->disk('public')
                            ->imageEditor()
                            ->columnSpanFull(),
                        FileUpload::make('gallery')
                            ->label('Gallery')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->directory('business-gallery')
                            ->disk('public')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
