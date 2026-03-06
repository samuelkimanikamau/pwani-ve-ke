<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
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
                            ->searchable()
                            ->preload(),
                        Select::make('category_id')
                            ->relationship('category', 'name', fn ($query) => $query->where('type', 'service'))
                            ->searchable()
                            ->preload(),
                        Select::make('type')
                            ->options([
                                'county_government' => 'County Government',
                                'healthcare' => 'Healthcare',
                                'emergency' => 'Emergency',
                                'education' => 'Education',
                                'transport' => 'Transport',
                                'utility' => 'Utility',
                            ])
                            ->required()
                            ->searchable(),
                        TextInput::make('department'),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('process')
                            ->label('Process / Steps')
                            ->toolbarButtons(['bold', 'italic', 'link', 'orderedList', 'bulletList', 'h2', 'h3'])
                            ->columnSpanFull(),
                    ]),

                Section::make('Status & Contact')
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
                        TextInput::make('contact_phone')
                            ->tel(),
                        TextInput::make('contact_email')
                            ->email(),
                        TextInput::make('url')
                            ->url()
                            ->label('Official URL'),
                    ]),

                Section::make('Requirements')
                    ->columnSpan(2)
                    ->schema([
                        TagsInput::make('requirements')
                            ->placeholder('Add requirement...')
                            ->helperText('Press Enter after each requirement'),
                    ]),

                Section::make('Fees')
                    ->columnSpan(1)
                    ->schema([
                        Repeater::make('fees')
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->label('Fee Item'),
                                TextInput::make('amount')
                                    ->required(),
                            ])
                            ->defaultItems(0)
                            ->reorderable(),
                    ]),
            ]);
    }
}
