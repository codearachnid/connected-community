<?php

namespace App\Filament\Community\Resources\Credentials;

use App\Filament\Community\Resources\Credentials\Pages\CreateCredential;
use App\Filament\Community\Resources\Credentials\Pages\EditCredential;
use App\Filament\Community\Resources\Credentials\Pages\ListCredentials;
use App\Filament\Community\Resources\Credentials\Schemas\CredentialForm;
use App\Filament\Community\Resources\Credentials\Tables\CredentialsTable;
use App\Models\Credential;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CredentialResource extends Resource
{
    protected static ?string $model = Credential::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Members';

    public static function form(Schema $schema): Schema
    {
        return CredentialForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CredentialsTable::configure($table);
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
            'index' => ListCredentials::route('/'),
            'create' => CreateCredential::route('/create'),
            'edit' => EditCredential::route('/{record}/edit'),
        ];
    }
}
