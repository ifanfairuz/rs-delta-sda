<?php

namespace App\Filament\Resources\Checkups\Tables;

use App\Models\Checkup;
use App\Models\Recipe;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;

class CheckupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('date', 'desc')
            ->when(
                auth()->user()->roles->firstWhere('code', 'dokter'),
                fn(Table $table) => $table->modifyQueryUsing(fn($query) => $query->where('doctor_id', auth()->user()->id))
            )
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
                    ->color(fn($record) => match ($record->patient->gender) {
                        'M' => Color::Blue,
                        'F' => Color::Rose,
                    })
                    ->formatStateUsing(fn($record) => match ($record->patient->gender) {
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
                TextColumn::make('recipe.status')
                    ->label('Status Obat')
                    ->badge()
                    ->color(fn($record) => match ($record->recipe->status) {
                        Recipe::NOT_PROCESSED => Color::Red,
                        Recipe::PROCESSED => Color::Green,
                    })
                    ->formatStateUsing(fn($record) => match ($record->recipe->status) {
                        Recipe::NOT_PROCESSED => 'Belum Diproses',
                        Recipe::PROCESSED => 'Diproses',
                    })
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
                Action::make('process')
                    ->label('Proses')
                    ->hidden(fn(Checkup $record) => Gate::denies('process-recipe', [$record->recipe]))
                    ->icon(Heroicon::CheckCircle)
                    ->color(Color::Green)
                    ->url(fn(Checkup $record) => route('filament.web.resources.checkups.process', $record->id)),
                Action::make('print')
                    ->label('Resi Obat (PDF)')
                    ->icon(Heroicon::OutlinedDocument)
                    ->hidden(fn(Checkup $record) => Gate::denies('print-recipe', [$record->recipe]))
                    ->color(Color::Gray)
                    ->url(fn(Checkup $record) => route('checkups.print', $record->id), true)
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
