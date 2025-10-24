<?php

namespace App\Filament\Resources\Tasks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->image(),
                Select::make('status')
                    ->required()
                    ->options([
                        'pending' => 'Pending',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending'),
                ToggleButtons::make('priority')
                    ->required()
                    ->options([
                        'low' => 'Low',
                        'medium' => 'Medium',
                        'high' => 'High',
                    ])
                    ->grouped()
                    ->default('medium'),
                DatePicker::make('due_date'),
                Select::make('assigned_user_id')
                    ->relationship('assignee', 'name'),
                Select::make('project_id')
                    ->required()
                    ->relationship('project', 'name'),

                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),

                Hidden::make('created_by')
                    ->default(Auth::user()->id,'name')
                    ->dehydrated(true),
                Hidden::make('updated_by')
                    ->default(Auth::user()->id,'name')
                    ->dehydrated(true),
            ]);
    }
}
