<?php

namespace App\Filament\Resources\Checkups\Schemas;

use App\Filament\Resources\Patients\Schemas\PatientForm;
use App\Models\Patient;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class CheckupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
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
                    ->createOptionForm(fn(Schema $schema) => PatientForm::configure($schema))
                    ->columnSpanFull()
                    ->live()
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
                    ->columnSpanFull()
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
                        TextInput::make('temperature')
                            ->label('Suhu Tubuh')
                            ->rules('numeric')
                            ->suffix('°C'),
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
            ]);
    }
}
