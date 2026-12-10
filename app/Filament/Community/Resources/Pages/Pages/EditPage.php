<?php

namespace App\Filament\Community\Resources\Pages\Pages;

use App\Filament\Community\Resources\Pages\PageResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('viewOnSite')
                ->label(fn (): string => $this->getRecord()->isPublished() ? 'View live' : 'Preview draft')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(fn (): string => $this->getRecord()->url())
                ->openUrlInNewTab(),
            PageResource::duplicateAction(),
            DeleteAction::make(),
        ];
    }
}
