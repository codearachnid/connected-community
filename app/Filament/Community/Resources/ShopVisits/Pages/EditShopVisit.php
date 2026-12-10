<?php

namespace App\Filament\Community\Resources\ShopVisits\Pages;

use App\Filament\Community\Resources\ShopVisits\ShopVisitResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditShopVisit extends EditRecord
{
    protected static string $resource = ShopVisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
