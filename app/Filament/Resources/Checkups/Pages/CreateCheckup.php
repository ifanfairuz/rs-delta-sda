<?php

namespace App\Filament\Resources\Checkups\Pages;

use App\Filament\Resources\Checkups\CheckupResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCheckup extends CreateRecord
{
    protected static string $resource = CheckupResource::class;

    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['doctor_id'] = auth()->user()->id;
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
