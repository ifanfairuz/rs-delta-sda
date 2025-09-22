<?php

namespace App\Filament\Resources\Checkups\Pages;

use App\Filament\Resources\Checkups\CheckupResource;
use App\Models\Checkup;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;
use Filament\Support\Colors\Color;
use Illuminate\Support\Facades\Gate;

class ViewCheckup extends ViewRecord
{
    protected static string $resource = CheckupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            Action::make('print')
                ->label('Resi Obat (PDF)')
                ->icon(Heroicon::OutlinedDocument)
                ->hidden(fn(Checkup $record) => Gate::denies('print-recipe', [$record->recipe]))
                ->color(Color::Gray)
                ->url(fn(Checkup $record) => route('checkups.print', $record->id), true)
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['recipes'] = $this->record->recipe->details;
        return $data;
    }
}
