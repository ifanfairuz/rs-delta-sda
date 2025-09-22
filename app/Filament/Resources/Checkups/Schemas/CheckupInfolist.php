<?php

namespace App\Filament\Resources\Checkups\Schemas;

use App\Models\Checkup;
use App\Models\DocCheckup;
use App\Models\Recipe;
use App\Models\RecipeDetail;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

class CheckupInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Pasien')
                    ->columnSpanFull()
                    ->columns(2)
                    ->components([
                        TextEntry::make('patient.name')
                            ->label('Nama'),
                        TextEntry::make('patient.gender')
                            ->label('Jenis kelamin')
                            ->badge()
                            ->formatStateUsing(fn($state) => match ($state) {
                                'M' => 'Laki-laki',
                                'F' => 'Perempuan',
                            })
                            ->color(fn($state) => match ($state) {
                                'M' => Color::Blue,
                                'F' => Color::Rose,
                            }),
                        TextEntry::make('patient.birthday')
                            ->label('Tanggal lahir')
                            ->date('l, d F Y'),
                        TextEntry::make('patient.birthday')
                            ->label('Umur')
                            ->formatStateUsing(fn($record) => $record->patient->age() . " Tahun"),
                        TextEntry::make('patient.marital_status')
                            ->label('Status keluarga')
                            ->formatStateUsing(fn($state) => match ($state) {
                                'S' => 'Belum Kawin',
                                'M' => 'Kawin',
                                'D' => 'Duda/Janda',
                            }),
                        TextEntry::make('patient.phone')
                            ->label('Telepon'),
                        TextEntry::make('patient.address')
                            ->label('Alamat')
                            ->columnSpanFull(),
                    ]),
                Section::make('Dokumen Pemeriksaan')
                    ->columnSpanFull()
                    ->columns(1)
                    ->hidden(fn(Checkup $record) => $record->docs->count() === 0)
                    ->components([
                        RepeatableEntry::make('docs')
                            ->hiddenLabel()
                            ->columns(1)
                            ->components([
                                TextEntry::make('name')
                                    ->label('Nama Dokumen'),
                                TextEntry::make('file')
                                    ->label('File Dokumen')
                                    ->color('primary')
                                    ->weight('bold')
                                    ->icon(Heroicon::OutlinedDocument)
                                    ->url(fn(DocCheckup $record) => Storage::temporaryUrl($record->file, now()->addMinutes(30)), true)
                            ]),
                    ]),
                Section::make('Hasil Pemeriksaan')
                    ->columnSpanFull()
                    ->columns(2)
                    ->components([
                        TextEntry::make('doctor.name')
                            ->label('Dokter'),
                        TextEntry::make('date')
                            ->label('Tgl Pemeriksaan')
                            ->date('d/m/Y H:i'),
                        TextEntry::make('height')
                            ->label('Tinggi Badan')
                            ->formatStateUsing(fn($state) => !empty($state) ? ($state . " cm") : '-'),
                        TextEntry::make('weight')
                            ->label('Berat Badan')
                            ->formatStateUsing(fn($state) => !empty($state) ? ($state . " Kg") : '-'),
                        TextEntry::make('patient.blood')
                            ->label('Golongan Darah')
                            ->formatStateUsing(fn($state) => !empty($state) ? $state : '-'),
                        TextEntry::make('temperature')
                            ->label('Suhu Tubuh')
                            ->formatStateUsing(fn($state) => !empty($state) ? ($state . " °C") : '-'),
                        TextEntry::make('systole')
                            ->label('Sistol')
                            ->formatStateUsing(fn($state) => !empty($state) ? ($state . " mmHg") : '-'),
                        TextEntry::make('diastole')
                            ->label('Diastol')
                            ->formatStateUsing(fn($state) => !empty($state) ? ($state . " mmHg") : '-'),
                        TextEntry::make('pulse')
                            ->label('Heart Pulse')
                            ->formatStateUsing(fn($state) => !empty($state) ? ($state . " bpm") : '-'),
                        TextEntry::make('respiratory_rate')
                            ->label('Tingkat Respiratoris')
                            ->formatStateUsing(fn($state) => !empty($state) ? ($state . " bpm") : '-'),
                        TextEntry::make('oxygen_saturation')
                            ->label('Saturasi Oksigen')
                            ->formatStateUsing(fn($state) => !empty($state) ? ($state . "%") : '-'),
                        TextEntry::make('note')
                            ->label('Catatan')
                            ->columnSpanFull(),
                    ]),
                Section::make('Resep Obat')
                    ->columnSpanFull()
                    ->columns(2)
                    ->hidden(fn() => auth()->user()->cannot('viewAny', Recipe::class))
                    ->components([
                        TextEntry::make('recipe.status')
                            ->label('Status')
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                Recipe::NOT_PROCESSED => Color::Red,
                                Recipe::PROCESSED => Color::Green,
                            })
                            ->formatStateUsing(fn($state) => match ($state) {
                                Recipe::NOT_PROCESSED => 'Belum Diproses',
                                Recipe::PROCESSED => 'Diproses',
                            }),
                        TextEntry::make('recipe.apoteker.name')
                            ->label('Apoteker')
                            ->hidden(fn($record) => empty($record->recipe->apoteker)),
                        RepeatableEntry::make('medicines')
                            ->label('Daftar Obat')
                            ->columnSpanFull()
                            ->columns(2)
                            ->components([
                                TextEntry::make('medicine_name')
                                    ->label('Obat'),
                                TextEntry::make('dosage')
                                    ->label('Dosis Konsumsi')
                                    ->formatStateUsing(fn(RecipeDetail $record) => $record->dosageInfo()),
                                TextEntry::make('qty')
                                    ->label('Jumlah Obat'),
                                TextEntry::make('medicine_price')
                                    ->label('Harga Satuan')
                                    ->money('IDR', locale: 'id', decimalPlaces: 0),
                                TextEntry::make('instructions')
                                    ->label('Instruksi Khusus')
                                    ->columnSpanFull()
                                    ->hidden(fn(RecipeDetail $record) => empty($record->instructions)),
                            ]),
                    ]),
            ]);
    }
}
