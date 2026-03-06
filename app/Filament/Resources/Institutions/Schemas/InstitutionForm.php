<?php

namespace App\Filament\Resources\Institutions\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class InstitutionForm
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
                            ->relationship('category', 'name', fn ($query) => $query->where('type', 'institution'))
                            ->searchable()
                            ->preload(),
                        Select::make('type')
                            ->options([
                                'school' => 'School',
                                'university' => 'University',
                                'tvet' => 'TVET',
                                'hospital' => 'Hospital',
                                'library' => 'Library',
                                'museum' => 'Museum',
                            ])
                            ->required()
                            ->searchable(),
                        Textarea::make('description')
                            ->rows(4)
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
                        Toggle::make('is_verified'),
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

                Section::make('Media')
                    ->columnSpan(1)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Featured Image')
                            ->image()
                            ->directory('institution-images')
                            ->disk('public')
                            ->imageEditor(),
                    ]),
            ]);
    }
}
