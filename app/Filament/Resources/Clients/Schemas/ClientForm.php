<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel(),
                Textarea::make('address')
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ])
                    ->required()
                    ->default('active'),
                Select::make('created_by')
                    ->relationship('creator', 'name')
                    ->default(Auth::user()->id,'name')
                    ->preload()
                    ->disabled()
                    ->dehydrated(true)
                    ->required(),
                Select::make('updated_by')
                    ->relationship('updater', 'name')
                    ->preload()
                    ->disabled()
                    ->default(Auth::user()->id,'name')
                    ->dehydrated(true)
                    ->required(),
            ]);
    }
}
