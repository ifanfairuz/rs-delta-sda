<?php

namespace App\Filament\Resources\Checkups;

use App\Filament\Resources\Checkups\Pages\CreateCheckup;
use App\Filament\Resources\Checkups\Pages\EditCheckup;
use App\Filament\Resources\Checkups\Pages\ListCheckups;
use App\Filament\Resources\Checkups\Pages\ProcessCheckup;
use App\Filament\Resources\Checkups\Pages\ViewCheckup;
use App\Filament\Resources\Checkups\Schemas\CheckupForm;
use App\Filament\Resources\Checkups\Schemas\CheckupInfolist;
use App\Filament\Resources\Checkups\Tables\CheckupsTable;
use App\Models\Checkup;
use App\Models\Recipe;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CheckupResource extends Resource
{
    protected static ?string $model = Checkup::class;

    protected static ?string $modelLabel = 'Pemeriksaan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CheckBadge;

    protected static ?string $recordTitleAttribute = 'Pemeriksaan';

    protected static string|UnitEnum|null $navigationGroup = 'Pemeriksaan';

    protected static ?string $navigationBadgeTooltip = 'Jumlah resep obat belum di proses';

    public static function getNavigationBadge(): ?string
    {
        return Recipe::query()->where('status', Recipe::NOT_PROCESSED)->count();
    }

    public static function form(Schema $schema): Schema
    {
        return CheckupForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CheckupInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CheckupsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCheckups::route('/'),
            'create' => CreateCheckup::route('/create'),
            'view' => ViewCheckup::route('/{record}'),
            'edit' => EditCheckup::route('/{record}/edit'),
            'process' => ProcessCheckup::route('/{record}/process'),
        ];
    }
}
