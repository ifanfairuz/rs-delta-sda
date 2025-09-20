<?php

namespace App\Filament\Resources\Patients\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;

class PatientInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextEntry::make('name')
                    ->label('Nama'),
                TextEntry::make('gender')
                    ->label('Jenis kelamin')
                    ->badge()
                    ->formatStateUsing(fn($record) => match ($record->gender) {
                        'M' => 'Laki-laki',
                        'F' => 'Perempuan',
                    })
                    ->color(fn($record) => match ($record->gender) {
                        'M' => Color::Blue,
                        'F' => Color::Rose,
                    }),
                TextEntry::make('birthday')
                    ->label('Tanggal lahir')
                    ->date('l, d F Y'),
                TextEntry::make('marital_status')
                    ->label('Status keluarga')
                    ->formatStateUsing(fn($record) => match ($record->marital_status) {
                        'S' => 'Belum Kawin',
                        'M' => 'Kawin',
                        'D' => 'Duda/Janda',
                    }),
                TextEntry::make('phone')
                    ->label('Telepon'),
                TextEntry::make('address')
                    ->label('Alamat')
                    ->columnSpanFull(),
            ]);
    }
}
