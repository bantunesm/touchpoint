<?php

namespace App\Filament\Imports;

use App\Models\Contact;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Filament\Facades\Filament;

class ContactImporter extends Importer
{
    protected static ?string $model = Contact::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('first_name')
                ->label('Prénom')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('last_name')
                ->label('Nom')
                ->rules(['max:255']),
            ImportColumn::make('company')
                ->label('Entreprise')
                ->rules(['max:255']),
            ImportColumn::make('email')
                ->label('E-mail')
                ->rules(['nullable', 'email', 'max:255']),
            ImportColumn::make('phone')
                ->label('Téléphone')
                ->rules(['max:255']),
            ImportColumn::make('job_title')
                ->label('Poste')
                ->rules(['max:255']),
            ImportColumn::make('source')
                ->label('Source')
                ->rules(['max:255']),
            ImportColumn::make('notes')
                ->label('Notes'),
        ];
    }

    public function resolveRecord(): ?Contact
    {
        $workspaceId = Filament::getTenant()->id;

        // Chercher un contact existant par prénom + nom dans le workspace
        if (!empty($this->data['first_name']) && !empty($this->data['last_name'])) {
            $existing = Contact::where('workspace_id', $workspaceId)
                ->where('first_name', $this->data['first_name'])
                ->where('last_name', $this->data['last_name'])
                ->first();

            if ($existing) {
                return $existing;
            }
        }

        // Sinon chercher par email si présent
        if (!empty($this->data['email'])) {
            $existing = Contact::where('workspace_id', $workspaceId)
                ->where('email', $this->data['email'])
                ->first();

            if ($existing) {
                return $existing;
            }
        }

        return new Contact();
    }

    public function beforeCreate(): void
    {
        $this->record->workspace_id = Filament::getTenant()->id;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $count = number_format($import->successful_rows);

        return "{$count} contacts importés avec succès.";
    }
}
