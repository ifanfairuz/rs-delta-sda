<?php

namespace App\Filament\Resources\Patients\Schemas;

use App\Rules\IndonesianPhoneNumber;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PatientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(4)
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->autocomplete('name')
                    ->rules('required')
                    ->required()
                    ->rules('required|string|max:255')
                    ->columnSpan(2),
                Select::make('gender')
                    ->label('Jenis kelamin')
                    ->placeholder('Pilih Jenis Kelamin')
                    ->rules('required')
                    ->required()
                    ->rules('required|string|max:1|in:M,F')
                    ->options([
                        'M' => 'Laki-laki',
                        'F' => 'Perempuan',
                    ]),
                Select::make('marital_status')
                    ->label('Status keluarga')
                    ->placeholder('Pilih Status Keluarga')
                    ->rules('required|string|max:1|in:S,M,D')
                    ->required()
                    ->options([
                        'S' => 'Belum Kawin',
                        'M' => 'Kawin',
                        'D' => 'Duda/Janda',
                    ]),
                DatePicker::make('birthday')
                    ->label('Tanggal lahir')
                    ->rules('required|date|before_or_equal:today')
                    ->required(),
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
                TextInput::make('phone')
                    ->label('Telepon')
                    ->type('tel')
                    ->rules(['string', 'max:15', new IndonesianPhoneNumber])
                    ->autocomplete('tel')
                    ->columnSpan(2),
                Textarea::make('address')
                    ->label('Alamat')
                    ->columnSpanFull()
                    ->required()
                    ->rules('required|string|max:500'),
            ]);
    }
}
