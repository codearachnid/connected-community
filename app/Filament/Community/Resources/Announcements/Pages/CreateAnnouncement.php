<?php

namespace App\Filament\Community\Resources\Announcements\Pages;

use App\Filament\Community\Resources\Announcements\AnnouncementResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAnnouncement extends CreateRecord
{
    protected static string $resource = AnnouncementResource::class;
}
