<?php

namespace App\Filament\Resources\TripBookings\Pages;

use App\Filament\Resources\TripBookings\TripBookingResource;
use Filament\Resources\Pages\ListRecords;

class ListTripBookings extends ListRecords
{
    protected static string $resource = TripBookingResource::class;
}
