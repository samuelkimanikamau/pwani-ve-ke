<?php

namespace App\Filament\Resources\TripBookings;

use App\Filament\Resources\TripBookings\Pages\EditTripBooking;
use App\Filament\Resources\TripBookings\Pages\ListTripBookings;
use App\Filament\Resources\TripBookings\Pages\ViewTripBooking;
use App\Filament\Resources\TripBookings\Schemas\TripBookingForm;
use App\Filament\Resources\TripBookings\Schemas\TripBookingInfolist;
use App\Filament\Resources\TripBookings\Tables\TripBookingsTable;
use App\Models\TripBooking;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TripBookingResource extends Resource
{
    protected static ?string $model = TripBooking::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;

    protected static \UnitEnum|string|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'reference';

    protected static ?string $navigationLabel = 'Trip Bookings';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return TripBookingForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TripBookingInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TripBookingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTripBookings::route('/'),
            'view' => ViewTripBooking::route('/{record}'),
            'edit' => EditTripBooking::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'pending')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }
}
