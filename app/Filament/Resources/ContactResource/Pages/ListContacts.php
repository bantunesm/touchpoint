<?php

namespace App\Filament\Resources\ContactResource\Pages;

use App\Filament\Imports\ContactImporter;
use App\Filament\Resources\ContactResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListContacts extends ListRecords
{
    protected static string $resource = ContactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ImportAction::make()
                ->importer(ContactImporter::class)
                ->label('Importer CSV'),
            Actions\CreateAction::make(),
        ];
    }
}
