<?php

namespace App\Filament\Pages\Tenancy;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Tenancy\EditTenantProfile;

class EditWorkspaceProfile extends EditTenantProfile
{
    public static function getLabel(): string
    {
        return "Paramètres de l'espace";
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')
                ->label('Nom')
                ->required()
                ->maxLength(255),
            Textarea::make('description')
                ->label('Description')
                ->maxLength(1000),
        ]);
    }
}
