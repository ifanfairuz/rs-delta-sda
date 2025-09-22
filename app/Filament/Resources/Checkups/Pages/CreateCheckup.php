<?php

namespace App\Filament\Resources\Checkups\Pages;

use App\DeltaSuryaSdk\V1\DeltaSurya;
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

    protected function afterCreate(): void
    {
        $this->record->patient->update([
            'blood' => $this->data['blood'],
        ]);
        $this->record->recipe->save();
        $this->record->recipe->details()->createMany(array_map(fn(array $data) => [
            ...$data,
            'medicine_price' => DeltaSurya::medicinePrice($data['medicine_id'], $this->record->date),
        ], $this->data['recipes']));

        redirect()->route('filament.web.resources.checkups.view', $this->record->id);
    }
}
