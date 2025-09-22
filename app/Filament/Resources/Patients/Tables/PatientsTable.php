<?php

namespace App\Filament\Resources\Patients\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use SebastianBergmann\CodeCoverage\Report\Html\Colors;

class PatientsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('uid')
                    ->label('UID')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('gender')
                    ->label('Jenis kelamin')
                    ->sortable()
                    ->badge()
                    ->color(fn($record) => match ($record->gender) {
                        'M' => Color::Blue,
                        'F' => Color::Rose,
                    })
                    ->formatStateUsing(fn($record) => match ($record->gender) {
                        'M' => 'Laki-laki',
                        'F' => 'Perempuan',
                    }),
                TextColumn::make('birthday')
                    ->label('Tanggal lahir')
                    ->sortable()
                    ->toggleable()
                    ->date('d F Y'),
                TextColumn::make('marital_status')
                    ->label('Status keluarga')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->formatStateUsing(fn($record) => match ($record->marital_status) {
                        'S' => 'Belum Kawin',
                        'M' => 'Kawin',
                        'D' => 'Duda/Janda',
                    }),
                TextColumn::make('address')
                    ->label('Alamat')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('phone')
                    ->label('Telepon')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('gender')
                    ->options([
                        'M' => 'Laki-laki',
                        'F' => 'Perempuan',
                    ]),
                SelectFilter::make('marital_status')
                    ->options([
                        'S' => 'Belum Kawin',
                        'M' => 'Kawin',
                        'D' => 'Duda/Janda',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
