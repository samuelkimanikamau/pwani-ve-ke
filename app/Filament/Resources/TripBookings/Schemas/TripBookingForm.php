<?php

namespace App\Filament\Resources\TripBookings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TripBookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Update Booking')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'deposit_paid' => 'Deposit Paid',
                                'fully_paid' => 'Fully Paid',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                                'refunded' => 'Refunded',
                            ])
                            ->required(),
                        Select::make('payment_method')
                            ->options([
                                'mpesa' => 'M-Pesa',
                                'bank_transfer' => 'Bank Transfer',
                                'card' => 'Card',
                            ]),
                        TextInput::make('payment_reference')
                            ->label('Payment Reference')
                            ->placeholder('e.g. M-Pesa confirmation code'),
                        TextInput::make('amount_paid')
                            ->numeric()
                            ->prefix('KES'),
                        TextInput::make('assigned_to')
                            ->label('Assigned To')
                            ->placeholder('Staff member name'),
                        TextInput::make('total_amount')
                            ->numeric()
                            ->prefix('KES')
                            ->label('Total Amount (adjust if needed)'),
                        Textarea::make('admin_notes')
                            ->label('Admin Notes')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
