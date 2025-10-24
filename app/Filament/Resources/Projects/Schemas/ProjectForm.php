<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use phpDocumentor\Reflection\DocBlock\Tags\See;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                DateTimePicker::make('start_date'),
                DateTimePicker::make('end_date'),
                FileUpload::make('image_path')
                    ->disk('public')
                    ->preserveFilenames()
                    ->downloadable()
                    ->openable()
                    ->image(),
                ToggleButtons::make('status')
                    ->required()
                    ->options([
                        'pending' => 'Pending',
                        'on_hold' => 'On Hold',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->grouped()
                    ->default('pending'),
                Select::make('created_by')
                    ->relationship('creator', 'name')
                    ->default(Auth::user()->id,'name') 
                    ->required()
                    ->disabled()
                    ->dehydrated(true),
                Select::make('updated_by')
                    ->relationship('updater', 'name')
                    ->default(Auth::user()->id,'name')
                    ->disabled()
                    ->required()
                    ->dehydrated(true),
                Select::make('client_id')
                    ->relationship('client', 'name')
                    ->required(),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
            ]);
    }
}
