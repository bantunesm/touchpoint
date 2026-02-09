<?php

namespace App\Filament\Pages\Tenancy;

use App\Models\Workspace;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Tenancy\RegisterTenant;
use Illuminate\Support\Str;

class RegisterWorkspace extends RegisterTenant
{
    public static function getLabel(): string
    {
        return 'Nouvel espace de travail';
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

    protected function handleRegistration(array $data): Workspace
    {
        $workspace = Workspace::create([
            ...$data,
            'slug' => Str::slug($data['name']),
            'owner_id' => auth()->id(),
        ]);

        $workspace->users()->attach(auth()->id(), ['role' => 'owner']);

        return $workspace;
    }
}
