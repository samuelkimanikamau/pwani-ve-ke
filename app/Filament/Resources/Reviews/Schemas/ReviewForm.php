<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Review Target')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        Select::make('reviewable_type')
                            ->options([
                                'App\\Models\\Attraction' => 'Attraction',
                                'App\\Models\\Accommodation' => 'Accommodation',
                                'App\\Models\\Business' => 'Business',
                            ])
                            ->required()
                            ->label('Content Type'),
                        TextInput::make('reviewable_id')
                            ->required()
                            ->numeric()
                            ->label('Content ID'),
                        Textarea::make('comment')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Reviewer & Rating')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->placeholder('Guest review'),
                        TextInput::make('reviewer_name'),
                        TextInput::make('reviewer_email')
                            ->email(),
                        Select::make('rating')
                            ->options([
                                1 => '1 - Poor',
                                2 => '2 - Fair',
                                3 => '3 - Good',
                                4 => '4 - Very Good',
                                5 => '5 - Excellent',
                            ])
                            ->required(),
                        Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                            ])
                            ->default('pending')
                            ->required(),
                    ]),
            ]);
    }
}
