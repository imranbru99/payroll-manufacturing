<?php

namespace App\Filament\DeskWidgets;

use App\Models\PayrollManufacturingRecord;
use App\Models\PayrollManufacturingParty;
use App\Models\PayrollManufacturingCash;
use App\Models\PayrollManufacturingCrew;
use App\Models\PayrollManufacturingSupply;
use App\Models\PayrollManufacturingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Payroll Manufacturing', (string) PayrollManufacturingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Payroll Manufacturing', (string) PayrollManufacturingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live party rows')->color('primary'),            Stat::make('Money · Anchorhouse', (string) PayrollManufacturingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Singapore', (string) PayrollManufacturingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Payroll Manufacturing', (string) PayrollManufacturingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Anchorhouse', (string) PayrollManufacturingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live diary rows')->color('primary'),
        ];
    }
}
