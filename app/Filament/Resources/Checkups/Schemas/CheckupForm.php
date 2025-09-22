<?php

namespace App\Filament\Resources\Checkups\Schemas;

use App\DeltaSuryaSdk\V1\DeltaSurya;
use App\Filament\Resources\Patients\Schemas\PatientForm;
use App\Models\Patient;
use App\Models\RecipeDetail;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class CheckupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Select::make('patient_id')
                    ->label('Pasien')
                    ->placeholder('Pilih Pasien')
                    ->disabledOn('edit')
                    ->rules('required|exists:patients,id')
                    ->required()
                    ->relationship(
                        'patient',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn($query) => $query->select('patients.id', 'patients.name', 'patients.uid', 'patients.gender', 'patients.birthday')
                    )
                    ->getOptionLabelFromRecordUsing(fn(Patient $record) => "{$record->name} | " . ($record->gender == 'M' ? 'L' : 'P') . " - {$record->age()} Thn - {$record->uid}")
                    ->searchable(['name', 'uid', 'address'])
                    ->searchPrompt('Cari pasien berdasarkan uid, nama, atau alamat')
                    ->columnSpan(2)
                    ->createOptionForm(fn(Schema $schema) => PatientForm::configure($schema))
                    ->live(debounce: 500)
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        if (empty($get('blood')) && !empty($get('patient_id'))) {
                            $set('blood', Patient::find($get('patient_id'))->blood);
                        } else {
                            $set('blood', null);
                        }
                    }),
                DateTimePicker::make('date')
                    ->label('Tanggal pemeriksaan')
                    ->rules('required|date|before_or_equal:now')
                    ->required()
                    ->default(fn() => now()->setSecond(0)->format('Y-m-d H:i:s')),
                Section::make('Dokumen Pemeriksaan')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('docs')
                            ->reorderable(false)
                            ->hiddenLabel()
                            ->defaultItems(0)
                            ->addActionLabel('Tambah Dokumen')
                            ->addActionAlignment('left')
                            ->relationship('docs')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Dokumen')
                                    ->placeholder('Hasil Pemeriksaan Sebelumnya')
                                    ->required()
                                    ->rules('required|string|max:255'),
                                FileUpload::make('file')
                                    ->label('File Dokumen')
                                    ->rules('required|file|max:10240|mimes:pdf,jpg,jpeg,png,heic')
                                    ->mimeTypeMap([
                                        'pdf'  => 'application/pdf',
                                        'jpg'  => 'image/jpeg',
                                        'jpeg' => 'image/jpeg',
                                        'png'  => 'image/png',
                                        'heic' => 'image/heic',
                                    ])
                                    ->placeholder('Unggah Dokumen [pdf atau gambar] maksimal 10 MB')
                                    ->required()
                                    ->openable(),
                            ])
                            ->columnSpanFull(),
                    ]),
                Section::make('Hasil Pemeriksaan')
                    ->columnSpanFull()
                    ->columns(2)
                    ->components([
                        TextInput::make('height')
                            ->label('Tinggi Badan')
                            ->rules('numeric')
                            ->suffix('cm'),
                        TextInput::make('weight')
                            ->label('Berat Badan')
                            ->rules('numeric')
                            ->suffix('Kg'),
                        Select::make('blood')
                            ->label('Golongan Darah')
                            ->placeholder('Pilih Golongan Darah')
                            ->rules('string|max:2|in:A,B,AB,O')
                            ->options([
                                'A' => 'A',
                                'B' => 'B',
                                'AB' => 'AB',
                                'O' => 'O',
                            ]),
                        TextInput::make('temperature')
                            ->label('Suhu Tubuh')
                            ->rules('numeric')
                            ->suffix('°C'),
                        TextInput::make('systole')
                            ->label('Sistol')
                            ->rules('numeric')
                            ->suffix('mmHg'),
                        TextInput::make('diastole')
                            ->label('Diastol')
                            ->rules('numeric')
                            ->suffix('mmHg'),
                        TextInput::make('pulse')
                            ->label('Heart Pulse')
                            ->rules('numeric')
                            ->suffix('bpm'),
                        TextInput::make('respiratory_rate')
                            ->label('Tingkat Respiratoris')
                            ->rules('numeric')
                            ->suffix('bpm'),
                        TextInput::make('oxygen_saturation')
                            ->label('Saturasi Oksigen')
                            ->rules('numeric')
                            ->suffix('%'),
                        Textarea::make('note')
                            ->label('Catatan')
                            ->rules('string|max:1000')
                            ->columnSpanFull(),
                    ]),
                Section::make('Resep Obat')
                    ->columnSpanFull()
                    ->columns(1)
                    ->components([
                        Repeater::make('recipes')
                            ->hiddenLabel()
                            ->addActionAlignment('left')
                            ->addActionLabel('Tambah Resep')
                            ->columns(4)
                            ->schema([
                                Select::make('medicine_id')
                                    ->label('Obat')
                                    ->rules('required')
                                    ->required()
                                    ->columnSpan(3)
                                    ->options(DeltaSurya::medicineList()->mapWithKeys(fn($medicine) => [
                                        $medicine['id'] => $medicine['name'],
                                    ])->toArray())
                                    ->searchable()
                                    ->live(debounce: 500)
                                    ->afterStateUpdated(function (Set $set, Select $component) {
                                        $set('medicine_name', $component->getOptionLabel());
                                    }),
                                TextInput::make('medicine_name')
                                    ->label('Nama Obat')
                                    ->rules('required|string|max:255')
                                    ->required()
                                    ->hidden(true),
                                TextInput::make('qty')
                                    ->label('Jumlah Obat')
                                    ->rules('required|numeric')
                                    ->required()
                                    ->numeric()
                                    ->default(1),
                                TextInput::make('dosage')
                                    ->label('Dosis Konsumsi')
                                    ->placeholder('1 Tablet')
                                    ->rules('required|string|max:255')
                                    ->required()
                                    ->default('1 Tablet')
                                    ->live(debounce: 500)
                                    ->afterStateUpdated(function (Set $set, Get $get) {
                                        $set('dosage_info', RecipeDetail::getDosageInfo($get('dosage'), $get('duration'), $get('duration_unit'), $get('frequency'), $get('eating')));
                                    }),
                                Fieldset::make('Waktu')
                                    ->columns(2)
                                    ->columnSpan(2)
                                    ->schema([
                                        Select::make('eating')
                                            ->hiddenLabel()
                                            ->rules('required')
                                            ->required()
                                            ->default('A')
                                            ->options([
                                                'A' => 'Sesudah Makan',
                                                'B' => 'Sebelum Makan',
                                            ])
                                            ->live(debounce: 500)
                                            ->afterStateUpdated(function (Set $set, Get $get) {
                                                $set('dosage_info', RecipeDetail::getDosageInfo($get('dosage'), $get('duration'), $get('duration_unit'), $get('frequency'), $get('eating')));
                                            }),
                                        CheckboxList::make('frequency')
                                            ->hiddenLabel()
                                            ->rules('required|array|min:1')
                                            ->required()
                                            ->options([
                                                'Pagi' => 'Pagi',
                                                'Siang' => 'Siang',
                                                'Malam' => 'Malam',
                                            ])
                                            ->default(['Pagi', 'Siang', 'Malam'])
                                            ->live(debounce: 500)
                                            ->afterStateUpdated(function (Set $set, Get $get) {
                                                $set('dosage_info', RecipeDetail::getDosageInfo($get('dosage'), $get('duration'), $get('duration_unit'), $get('frequency'), $get('eating')));
                                            }),
                                    ]),
                                Fieldset::make('Frekuensi')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('duration')
                                            ->label('Durasi')
                                            ->rules('required|numeric')
                                            ->required()
                                            ->default(1)
                                            ->numeric()
                                            ->live(debounce: 500)
                                            ->afterStateUpdated(function (Set $set, Get $get) {
                                                $set('dosage_info', RecipeDetail::getDosageInfo($get('dosage'), $get('duration'), $get('duration_unit'), $get('frequency'), $get('eating')));
                                            }),
                                        Select::make('duration_unit')
                                            ->label('Unit')
                                            ->rules('required')
                                            ->required()
                                            ->options([
                                                'H' => 'Jam',
                                                'D' => 'Hari',
                                                'W' => 'Minggu',
                                                'M' => 'Bulan',
                                                'Y' => 'Tahun',
                                            ])
                                            ->default('D')
                                            ->live(debounce: 500)
                                            ->afterStateUpdated(function (Set $set, Get $get) {
                                                $set('dosage_info', RecipeDetail::getDosageInfo($get('dosage'), $get('duration'), $get('duration_unit'), $get('frequency'), $get('eating')));
                                            }),
                                    ]),
                                TextInput::make('dosage_info')
                                    ->label('Informasi Pemakaian')
                                    ->columnSpanFull()
                                    ->disabled()
                                    ->extraAttributes(['style' => 'box-shadow: none;border: none;background: transparent;color: inherit;'])
                                    ->default(function (Set $set, Get $get) {
                                        return RecipeDetail::getDosageInfo($get('dosage'), $get('duration'), $get('duration_unit'), $get('frequency'), $get('eating'));
                                    }),
                                Textarea::make('instructions')
                                    ->label('Instruksi Khusus')
                                    ->rules('string|max:1000')
                                    ->columnSpanFull(),
                            ])
                    ]),
            ]);
    }
}
