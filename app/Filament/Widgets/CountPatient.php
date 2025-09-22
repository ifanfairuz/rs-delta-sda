<?php

namespace App\Filament\Widgets;

use App\Models\Patient;
use App\Models\Recipe;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Gate;

class CountPatient extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $stats = [];

        if (auth()->user()->can('viewAny', \App\Models\Patient::class)) {
            $stats[] = Stat::make('Total Pasien', Patient::count());
        }

        if (auth()->user()->hasPermission('recipes:process')) {
            $stats[] = Stat::make('Reset Belum di Proses', Recipe::query()->where('status', Recipe::NOT_PROCESSED)->count());
        }

        return $stats;
    }
}
