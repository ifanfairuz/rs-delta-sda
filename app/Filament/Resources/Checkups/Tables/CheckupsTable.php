<?php

namespace App\Filament\Resources\Checkups\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CheckupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('patient.name')
                    ->label('Nama')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('patient.gender')
                    ->label('Jenis Kelamin')
                    ->badge()
                    ->color(fn($record) => match ($record->gender) {
                        'M' => Color::Blue,
                        'F' => Color::Rose,
                    })
                    ->formatStateUsing(fn($record) => match ($record->gender) {
                        'M' => 'Laki-laki',
                        'F' => 'Perempuan',
                    })
                    ->sortable()
                    ->searchable(),
                TextColumn::make('date')
                    ->label('Tgl Pemeriksaan')
                    ->date('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('doctor.name')
                    ->label('Dokter')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                Filter::make('date')
                    ->label('Tgl Pemeriksaan')
                    ->columns(2)
                    ->schema([
                        DatePicker::make('date_from')
                            ->label('Tgl Pemeriksaan Mulai'),
                        DatePicker::make('date_until')
                            ->label('Tgl Pemeriksaan Akhir'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query
                            ->when(
                                $data['date_from'],
                                fn(Builder $query, $date) => $query->whereDate('date', '>=', $date),
                            )
                            ->when(
                                $data['date_until'],
                                fn(Builder $query, $date) => $query->whereDate('date', '<=', $date),
                            );
                    }),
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
