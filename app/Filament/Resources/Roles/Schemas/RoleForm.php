<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Models\Role;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required()
                    ->disabled(fn(string $context, ?Role $record) => $context != 'create' && $record?->code === 'admin')
                    ->rules(fn(string $context, ?Role $record) => ['required', $context === 'create' ? 'unique:roles,code' : 'unique:roles,code,' . $record?->id])
                    ->label('Code'),
                TextInput::make('name')
                    ->required()
                    ->disabled(fn(string $context, ?Role $record) => $context != 'create' && $record?->code === 'admin')
                    ->rules('required')
                    ->label('Name'),
                Textarea::make('description')
                    ->columnSpanFull()
                    ->label('Description'),
            ]);
    }
}
