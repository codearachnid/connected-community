<?php

namespace App\Filament\Community\Resources\ShopVisits;

use App\Filament\Community\Resources\ShopVisits\Pages\CreateShopVisit;
use App\Filament\Community\Resources\ShopVisits\Pages\EditShopVisit;
use App\Filament\Community\Resources\ShopVisits\Pages\ListShopVisits;
use App\Filament\Community\Resources\ShopVisits\Schemas\ShopVisitForm;
use App\Filament\Community\Resources\ShopVisits\Tables\ShopVisitsTable;
use App\Models\ShopVisit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ShopVisitResource extends Resource
{
    protected static ?string $model = ShopVisit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static string|UnitEnum|null $navigationGroup = 'Members';

    public static function form(Schema $schema): Schema
    {
        return ShopVisitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ShopVisitsTable::configure($table);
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
            'index' => ListShopVisits::route('/'),
            'create' => CreateShopVisit::route('/create'),
            'edit' => EditShopVisit::route('/{record}/edit'),
        ];
    }
}
