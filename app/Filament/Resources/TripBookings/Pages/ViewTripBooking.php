<?php

namespace App\Filament\Resources\TripBookings\Pages;

use App\Filament\Resources\TripBookings\TripBookingResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTripBooking extends ViewRecord
{
    protected static string $resource = TripBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
