<?php

namespace App\Filament\Resources\Checkups\Pages;

use App\Filament\Resources\Checkups\CheckupResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCheckup extends EditRecord
{
    protected static string $resource = CheckupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['date'])) {
            $data['date'] = date_create($data['date']);
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->patient->blood = $this->data['blood'];
        $this->record->patient->save();

        redirect()->route('filament.web.resources.checkups.view', $this->record->id);
    }
}
