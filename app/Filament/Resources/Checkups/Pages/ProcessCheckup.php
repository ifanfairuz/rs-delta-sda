<?php

namespace App\Filament\Resources\Checkups\Pages;

use App\Filament\Resources\Checkups\CheckupResource;
use App\Filament\Resources\Checkups\Schemas\CheckupInfolist;
use App\Models\Recipe;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Gate;

class ProcessCheckup extends Page
{
    use InteractsWithRecord, InteractsWithSchemas;

    protected static string $resource = CheckupResource::class;

    protected string $view = 'filament.resources.checkups.pages.process-checkup';

    public function getTitle(): string | Htmlable
    {
        return "Proses Resep Obat";
    }

    /**
     * @param  array<string, mixed>  $parameters
     */
    public static function canAccess(array $parameters = []): bool
    {
        return Gate::allows('process-recipe', [$parameters['record']->recipe]);
    }

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function form(Schema $schema): Schema
    {
        return CheckupInfolist::configure($schema->record($this->record));
    }

    public function process(): Action
    {
        return Action::make('process')
            ->label('Proses')
            ->action(function () {
                try {
                    $this->record->recipe->update([
                        'apoteker_id' => auth()->user()->id,
                        'status' => Recipe::PROCESSED,
                    ]);

                    Notification::make()
                        ->body('Proses berhasil')
                        ->iconColor(Color::Green)
                        ->icon(Heroicon::CheckCircle)
                        ->send();

                    redirect()->route('filament.web.resources.checkups.view', $this->record->id);
                } catch (\Exception $e) {
                    Notification::make()
                        ->body('Proses gagal')
                        ->iconColor(Color::Red)
                        ->icon(Heroicon::XCircle)
                        ->send();
                }
            });
    }

    public function cancel(): Action
    {
        return Action::make('cancel')
            ->label('Batal')
            ->color('gray')
            ->url(fn() => url()->previous($this->getResourceUrl()));
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->process(),
        ];
    }
}
