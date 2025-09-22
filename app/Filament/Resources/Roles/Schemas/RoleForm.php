<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Models\Role;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        $isAdminRecord = fn(string $context, ?Role $record) => $context != 'create' && $record?->code === 'admin';

        return $schema
            ->components([
                TextInput::make('code')
                    ->required()
                    ->disabled($isAdminRecord)
                    ->rules(fn(string $context, ?Role $record) => ['required', $context === 'create' ? 'unique:roles,code' : 'unique:roles,code,' . $record?->id])
                    ->label('Kode'),
                TextInput::make('name')
                    ->required()
                    ->disabled($isAdminRecord)
                    ->rules('required')
                    ->label('Nama'),
                Textarea::make('description')
                    ->columnSpanFull()
                    ->label('Deskripsi'),
                Section::make('permissions')
                    ->hidden($isAdminRecord)
                    ->description('Atur hak akses untuk role ini.')
                    ->collapsible()
                    ->columns(1)
                    ->columnSpanFull()
                    ->components([
                        CheckboxList::make('permissions')
                            ->hiddenLabel()
                            ->disabled($isAdminRecord)
                            ->options(array_combine(config('permissions'), config('permissions')))
                    ]),
            ]);
    }
}
