<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->rules('required')
                    ->required(),
                TextInput::make('email')
                    ->label('Email Address')
                    ->email()
                    ->rules('required|email')
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->required(fn(string $context) => $context === 'create')
                    ->live(),
                TextInput::make('password_confirmation')
                    ->password()
                    ->rules('same:password')
                    ->required(fn(string $context, Get $get) => $context === 'create' || !empty($get('password'))),
                Select::make('roles')
                    ->label('Role')
                    ->columnSpanFull()
                    ->multiple()
                    ->relationship(titleAttribute: 'name', modifyQueryUsing: fn($query) => $query->select('roles.id', 'name'))
                    ->preload(),
                Section::make('Hak Akses')
                    ->description('Atur hak akses khusus untuk pengguna ini. (Hak Akses ini tidak berpengaruh ke role, Hak Akses dari role yang dipilih tetap akan selalu diaplikasikan).')
                    ->collapsible()
                    ->columns(1)
                    ->columnSpanFull()
                    ->components([
                        CheckboxList::make('permissions')
                            ->hiddenLabel()
                            ->options(array_combine(config('permissions'), config('permissions')))
                    ]),
            ]);
    }
}
