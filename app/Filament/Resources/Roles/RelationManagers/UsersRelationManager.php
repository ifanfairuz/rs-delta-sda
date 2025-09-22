<?php

namespace App\Filament\Resources\Roles\RelationManagers;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\AttachAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class UsersRelationManager extends RelationManager
{
    protected static string $relationship = 'users';

    protected static ?string $relatedResource = UserResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->heading("User dengan role {$this->ownerRecord->name}")
            ->headerActions([
                CreateAction::make(),
                AttachAction::make()
                    ->label("Tambahkan user sebagai {$this->ownerRecord->name}")
                    ->modalHeading("Tambahkan user sebagai {$this->ownerRecord->name}")
                    ->modalDescription("Cari user yang ingin ditambahkan berdasarkan nama atau email. bisa lebih dari satu user.")
                    ->modalSubmitActionLabel('Terapkan')
                    ->recordSelectSearchColumns(['email', 'name'])
                    ->recordTitle(fn($record) => "{$record->name} - {$record->email}")
                    ->recordSelectOptionsQuery(fn($query) => $query->select(['users.id', 'users.name', 'users.email']))
                    ->multiple()
                    ->attachAnother(false)
                    ->successNotificationTitle("Berhasil menambahkan user sebagai {$this->ownerRecord->name}")
                    ->closeModalByClickingAway(false),
            ])
            ->recordActions([
                DetachAction::make()
                    ->label("Copot {$this->ownerRecord->name}")
                    ->modalHeading(fn($record) => "Copot {$this->ownerRecord->name} dari {$record->email}")
                    ->modalSubmitActionLabel('Copot')
                    ->successNotificationTitle("Berhasil mencopot {$this->ownerRecord->name}")
            ])
            ->toolbarActions([
                DetachBulkAction::make()
                    ->label("Copot {$this->ownerRecord->name} dari user")
                    ->modalHeading("Copot {$this->ownerRecord->name} dari user yang dipilih")
                    ->modalSubmitActionLabel('Copot')
                    ->successNotificationTitle("Berhasil mencopot {$this->ownerRecord->name}")
            ]);
    }
}
