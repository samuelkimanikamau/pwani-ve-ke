<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Details')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')
                            ->weight('bold')
                            ->size('lg'),
                        TextEntry::make('email'),
                        TextEntry::make('roles.name')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'super_admin' => 'danger',
                                'panel_user' => 'info',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state) => str_replace('_', ' ', ucfirst($state)))
                            ->label('Roles'),
                        TextEntry::make('email_verified_at')
                            ->dateTime('M d, Y H:i')
                            ->label('Email Verified')
                            ->placeholder('Not verified'),
                    ]),

                Grid::make(2)->columnSpanFull()->schema([
                    Section::make('Timestamps')
                        ->schema([
                            TextEntry::make('created_at')
                                ->dateTime('M d, Y H:i')
                                ->label('Joined'),
                            TextEntry::make('updated_at')
                                ->dateTime('M d, Y H:i'),
                        ]),
                ]),
            ]);
    }
}
