<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use Filament\Facades\Filament;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Widgets\Widget;

class QuickActionsWidget extends Widget implements HasForms
{
    use InteractsWithForms;

    protected static ?int $sort = 0;

    protected static string $view = 'filament.widgets.quick-actions-widget';

    protected int | string | array $columnSpan = 'full';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'quick_type' => 'task',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Action rapide')
                    ->description('Créer une tâche ou note en un clic')
                    ->schema([
                        Select::make('quick_type')
                            ->label('Type')
                            ->options([
                                'task' => 'Tâche',
                                'note' => 'Note',
                                'call' => 'Appel',
                                'email' => 'E-mail',
                                'meeting' => 'Réunion',
                            ])
                            ->default('task')
                            ->required()
                            ->native(false),
                        TextInput::make('quick_title')
                            ->label('Titre')
                            ->placeholder('Ex: Relancer Yann Darwin, Préparer présentation...')
                            ->required(),
                        Select::make('quick_project_id')
                            ->label('Projet')
                            ->options(fn () => \App\Models\Project::where('workspace_id', Filament::getTenant()?->id)
                                ->where('status', 'active')
                                ->pluck('name', 'id'))
                            ->required(),
                    ])->columns(3),
            ])
            ->statePath('data');
    }

    public function create(): void
    {
        $data = $this->form->getState();

        Activity::create([
            'workspace_id' => Filament::getTenant()->id,
            'project_id' => $data['quick_project_id'],
            'created_by' => auth()->id(),
            'assigned_to' => auth()->id(),
            'type' => $data['quick_type'],
            'title' => $data['quick_title'],
            'due_at' => $data['quick_type'] === 'task' ? now()->addDay() : null,
        ]);

        $this->form->fill([
            'quick_type' => 'task',
            'quick_title' => '',
            'quick_project_id' => null,
        ]);

        Notification::make()
            ->title('Activité créée')
            ->success()
            ->send();
    }
}
