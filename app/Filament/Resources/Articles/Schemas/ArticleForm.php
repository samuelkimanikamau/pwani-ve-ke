<?php

namespace App\Filament\Resources\Articles\Schemas;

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

class ArticleForm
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
                        TextInput::make('title')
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
                            ->preload()
                            ->placeholder('All Counties'),
                        Select::make('category_id')
                            ->relationship('category', 'name', fn ($query) => $query->where('type', 'article'))
                            ->searchable()
                            ->preload(),
                        Select::make('author_id')
                            ->relationship('author', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('type')
                            ->options([
                                'article' => 'Article',
                                'guide' => 'Guide',
                                'news' => 'News',
                                'feature' => 'Feature',
                            ])
                            ->default('article')
                            ->required(),
                        Textarea::make('excerpt')
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->toolbarButtons(['bold', 'italic', 'link', 'orderedList', 'bulletList', 'h2', 'h3', 'blockquote'])
                            ->columnSpanFull(),
                    ]),

                Section::make('Publishing')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'pending' => 'Pending',
                                'published' => 'Published',
                            ])
                            ->default('draft')
                            ->required(),
                        DateTimePicker::make('published_at')
                            ->native(false),
                        Toggle::make('is_featured')
                            ->helperText('Show on homepage'),
                        TextInput::make('views_count')
                            ->numeric()
                            ->default(0)
                            ->disabled()
                            ->dehydrated(),
                    ]),

                Section::make('Media')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Featured Image')
                            ->image()
                            ->directory('article-images')
                            ->disk('public')
                            ->imageEditor()
                            ->columnSpanFull(),
                        FileUpload::make('gallery')
                            ->label('Gallery')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->directory('article-gallery')
                            ->disk('public')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
