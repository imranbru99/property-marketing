<?php

namespace App\Filament\DeskWidgets;

use App\Models\PropertyMarketingRecord;
use App\Models\PropertyMarketingParty;
use App\Models\PropertyMarketingCash;
use App\Models\PropertyMarketingCrew;
use App\Models\PropertyMarketingSupply;
use App\Models\PropertyMarketingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Property Marketing', (string) PropertyMarketingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Property Marketing', (string) PropertyMarketingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Orchardtable', (string) PropertyMarketingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Doha', (string) PropertyMarketingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Property Marketing', (string) PropertyMarketingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Orchardtable', (string) PropertyMarketingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
