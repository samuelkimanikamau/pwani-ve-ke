<?php

namespace App\Filament\Resources\TripBookings\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TripBookingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->columnSpanFull()->schema([
                    Section::make('Booking Details')
                        ->columnSpan(2)
                        ->columns(2)
                        ->schema([
                            TextEntry::make('reference')
                                ->weight('bold')
                                ->size('lg')
                                ->copyable(),
                            TextEntry::make('status')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'pending' => 'warning',
                                    'confirmed' => 'info',
                                    'deposit_paid' => 'warning',
                                    'fully_paid' => 'success',
                                    'completed' => 'success',
                                    'cancelled' => 'danger',
                                    'refunded' => 'gray',
                                    default => 'gray',
                                }),
                            TextEntry::make('trip.title')
                                ->label('Trip')
                                ->columnSpanFull(),
                            TextEntry::make('trip.uuid')
                                ->label('Trip URL')
                                ->formatStateUsing(fn (string $state) => url('/trips/' . $state))
                                ->copyable(),
                            TextEntry::make('created_at')
                                ->dateTime('l, F j, Y g:i A')
                                ->label('Submitted'),
                        ]),

                    Section::make('Customer')
                        ->columnSpan(1)
                        ->schema([
                            TextEntry::make('customer_name')
                                ->label('Name'),
                            TextEntry::make('customer_email')
                                ->label('Email')
                                ->copyable(),
                            TextEntry::make('customer_phone')
                                ->label('Phone')
                                ->copyable(),
                            TextEntry::make('number_of_travelers')
                                ->label('Travelers'),
                        ]),
                ]),

                Grid::make(2)->columnSpanFull()->schema([
                    Section::make('Travel Dates')
                        ->schema([
                            TextEntry::make('preferred_start_date')
                                ->date('l, F j, Y')
                                ->label('Start Date'),
                            TextEntry::make('preferred_end_date')
                                ->date('l, F j, Y')
                                ->label('End Date')
                                ->placeholder('-'),
                            TextEntry::make('special_requests')
                                ->label('Special Requests')
                                ->placeholder('None'),
                        ]),

                    Section::make('Financials')
                        ->schema([
                            TextEntry::make('subtotal')
                                ->money('KES')
                                ->label('Trip Cost'),
                            TextEntry::make('service_fee')
                                ->money('KES')
                                ->label('Service Fee (Commission)')
                                ->color('success'),
                            TextEntry::make('total_amount')
                                ->money('KES')
                                ->label('Total Amount')
                                ->weight('bold'),
                            TextEntry::make('amount_paid')
                                ->money('KES')
                                ->label('Amount Paid'),
                            TextEntry::make('balance_due')
                                ->money('KES')
                                ->label('Balance Due')
                                ->state(fn ($record) => $record->balance_due)
                                ->color('danger'),
                            TextEntry::make('payment_method')
                                ->label('Payment Method')
                                ->placeholder('Not yet paid')
                                ->formatStateUsing(fn (?string $state) => match ($state) {
                                    'mpesa' => 'M-Pesa',
                                    'bank_transfer' => 'Bank Transfer',
                                    'card' => 'Card',
                                    default => $state ?? '-',
                                }),
                            TextEntry::make('payment_reference')
                                ->label('Payment Ref')
                                ->placeholder('-')
                                ->copyable(),
                        ]),
                ]),

                Section::make('Admin Notes')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('admin_notes')
                            ->hiddenLabel()
                            ->placeholder('No admin notes.')
                            ->columnSpanFull(),
                        TextEntry::make('assigned_to')
                            ->label('Assigned To')
                            ->placeholder('Unassigned'),
                    ]),
            ]);
    }
}
