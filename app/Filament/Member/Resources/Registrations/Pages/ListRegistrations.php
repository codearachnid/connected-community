<?php

namespace App\Filament\Member\Resources\Registrations\Pages;

use App\Filament\Member\Resources\Registrations\RegistrationResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListRegistrations extends ListRecords
{
    protected static string $resource = RegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('browse')
                ->label('Browse events')
                ->url(route('events.index')),
        ];
    }
}
