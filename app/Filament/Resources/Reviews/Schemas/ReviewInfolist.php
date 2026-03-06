<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReviewInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Review Details')
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        TextEntry::make('reviewable_type')
                            ->label('Reviewed Item Type')
                            ->formatStateUsing(fn (string $state) => class_basename($state)),
                        TextEntry::make('reviewable.name')
                            ->label('Reviewed Item')
                            ->placeholder('-'),
                        TextEntry::make('rating')
                            ->formatStateUsing(fn (int $state): string => str_repeat('★', $state) . str_repeat('☆', 5 - $state))
                            ->color('warning')
                            ->size('lg'),
                        TextEntry::make('comment')
                            ->columnSpanFull()
                            ->placeholder('No comment'),
                    ]),

                Grid::make(3)->columnSpanFull()->schema([
                    Section::make('Reviewer')
                        ->columnSpan(2)
                        ->columns(2)
                        ->schema([
                            TextEntry::make('user.name')
                                ->label('Registered User')
                                ->placeholder('Guest'),
                            TextEntry::make('reviewer_name')
                                ->label('Name')
                                ->placeholder('-'),
                            TextEntry::make('reviewer_email')
                                ->label('Email')
                                ->placeholder('-'),
                        ]),

                    Section::make('Status')
                        ->columnSpan(1)
                        ->schema([
                            TextEntry::make('status')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'approved' => 'success',
                                    'pending' => 'warning',
                                    'rejected' => 'danger',
                                    default => 'gray',
                                }),
                            TextEntry::make('created_at')
                                ->dateTime('M d, Y H:i'),
                        ]),
                ]),
            ]);
    }
}
