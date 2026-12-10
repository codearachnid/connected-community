<?php

namespace App\Filament\Community\Resources\ShopVisits\Pages;

use App\Filament\Community\Resources\ShopVisits\ShopVisitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListShopVisits extends ListRecords
{
    protected static string $resource = ShopVisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
