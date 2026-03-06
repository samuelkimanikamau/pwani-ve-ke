<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ArticleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Article Details')
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        ImageEntry::make('image')
                            ->hiddenLabel()
                            ->height(200)
                            ->columnSpanFull(),
                        TextEntry::make('title')
                            ->weight('bold')
                            ->size('lg'),
                        TextEntry::make('county.name')
                            ->label('County')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('category.name')
                            ->label('Category')
                            ->placeholder('-'),
                        TextEntry::make('excerpt')
                            ->columnSpanFull()
                            ->placeholder('-'),
                        TextEntry::make('content')
                            ->html()
                            ->columnSpanFull()
                            ->placeholder('-'),
                    ]),

                Grid::make(3)->columnSpanFull()->schema([
                    Section::make('Publishing')
                        ->columnSpan(2)
                        ->columns(2)
                        ->schema([
                            TextEntry::make('type')
                                ->badge()
                                ->color('info')
                                ->formatStateUsing(fn (string $state) => ucfirst($state)),
                            TextEntry::make('author.name')
                                ->label('Author')
                                ->placeholder('-'),
                            TextEntry::make('published_at')
                                ->dateTime('l, F j, Y g:i A')
                                ->placeholder('Not published'),
                            TextEntry::make('created_at')
                                ->dateTime('M d, Y H:i'),
                        ]),

                    Section::make('Status')
                        ->columnSpan(1)
                        ->schema([
                            TextEntry::make('status')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'published' => 'success',
                                    'pending' => 'warning',
                                    'draft' => 'gray',
                                    default => 'gray',
                                }),
                            IconEntry::make('is_featured')
                                ->boolean()
                                ->label('Featured'),
                            TextEntry::make('views_count')
                                ->numeric()
                                ->label('Views'),
                        ]),
                ]),
            ]);
    }
}
