<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('type')
                    ->required()
                    ->options([
                        'project' => 'Project',
                        'task' => 'Task',
                    ])
                    ->default('project'),
                Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
