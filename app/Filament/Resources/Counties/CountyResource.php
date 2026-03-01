<?php

namespace App\Filament\Resources\Counties;

use App\Filament\Resources\Counties\Pages\CreateCounty;
use App\Filament\Resources\Counties\Pages\EditCounty;
use App\Filament\Resources\Counties\Pages\ListCounties;
use App\Filament\Resources\Counties\Pages\ViewCounty;
use App\Filament\Resources\Counties\Schemas\CountyForm;
use App\Filament\Resources\Counties\Schemas\CountyInfolist;
use App\Filament\Resources\Counties\Tables\CountiesTable;
use App\Models\County;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CountyResource extends Resource
{
    protected static ?string $model = County::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static \UnitEnum|string|null $navigationGroup = 'MASTER DATA';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CountyForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CountyInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CountiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCounties::route('/'),
            'create' => CreateCounty::route('/create'),
            'view' => ViewCounty::route('/{record}'),
            'edit' => EditCounty::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
