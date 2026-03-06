<?php

namespace App\Filament\Resources\TripBookings\Pages;

use App\Filament\Resources\TripBookings\TripBookingResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTripBooking extends EditRecord
{
    protected static string $resource = TripBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
