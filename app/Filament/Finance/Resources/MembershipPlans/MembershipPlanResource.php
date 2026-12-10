<?php

namespace App\Filament\Finance\Resources\MembershipPlans;

use App\Filament\Finance\Resources\MembershipPlans\Pages\CreateMembershipPlan;
use App\Filament\Finance\Resources\MembershipPlans\Pages\EditMembershipPlan;
use App\Filament\Finance\Resources\MembershipPlans\Pages\ListMembershipPlans;
use App\Filament\Finance\Resources\MembershipPlans\Schemas\MembershipPlanForm;
use App\Filament\Finance\Resources\MembershipPlans\Tables\MembershipPlansTable;
use App\Models\MembershipPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MembershipPlanResource extends Resource
{
    protected static ?string $model = MembershipPlan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Dues';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MembershipPlanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MembershipPlansTable::configure($table);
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
            'index' => ListMembershipPlans::route('/'),
            'create' => CreateMembershipPlan::route('/create'),
            'edit' => EditMembershipPlan::route('/{record}/edit'),
        ];
    }
}
