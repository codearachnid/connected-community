<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\Filament\CommunityPanelProvider;
use App\Providers\Filament\FinancePanelProvider;
use App\Providers\Filament\MemberPanelProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    CommunityPanelProvider::class,
    FinancePanelProvider::class,
    MemberPanelProvider::class,
];
