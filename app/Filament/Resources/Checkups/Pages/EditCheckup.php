<?php

namespace App\Filament\Resources\Checkups\Pages;

use App\DeltaSuryaSdk\V1\DeltaSurya;
use App\Filament\Resources\Checkups\CheckupResource;
use App\Models\RecipeDetail;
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

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['recipes'] = $this->record->recipe->details->map(fn(RecipeDetail $detail) => [
            ...$detail->toArray(),
            'dosage_info' => $detail->dosageInfo(),
        ])->toArray();

        return $data;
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
        if (@$this->data['blood']) {
            $this->record->patient->update([
                'blood' => $this->data['blood'],
            ]);
        }

        $creates = [];
        $ids = [];
        foreach ($this->data['recipes'] as $recipe) {
            if (@$recipe['id']) {
                $id = $recipe['id'];
                unset($recipe['id']);
                unset($recipe['dosage_info']);
                $this->record->medicines()->where('recipe_details.id', $id)->update([
                    ...$recipe,
                    'medicine_price' => DeltaSurya::medicinePrice($recipe['medicine_id'], $this->record->date),
                ]);
                $ids[] = $id;
            } else {
                $creates[] = [
                    ...$recipe,
                    'medicine_price' => DeltaSurya::medicinePrice($recipe['medicine_id'], $this->record->date),
                ];
            }
        }
        $this->record->medicines()->whereNotIn('recipe_details.id', $ids)->delete();
        $this->record->recipe->details()->createMany($creates);

        redirect()->route('filament.web.resources.checkups.view', $this->record->id);
    }
}
