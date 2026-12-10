<?php

namespace App\Filament\Member\Auth;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                SpatieMediaLibraryFileUpload::make('avatar')
                    ->collection('avatar')
                    ->avatar(),
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                Textarea::make('bio')
                    ->rows(3)
                    ->maxLength(2000),
                TextInput::make('location')
                    ->placeholder('Neighbourhood or town'),
                TextInput::make('skills')
                    ->placeholder('Turning, joinery, finishing…'),
                Toggle::make('directory_visible')
                    ->label('Show me in the member directory'),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
                $this->getCurrentPasswordFormComponent(),
            ]);
    }
}
