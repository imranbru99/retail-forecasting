<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailForecastingRecord;
use App\Models\RetailForecastingParty;
use App\Models\RetailForecastingCash;
use App\Models\RetailForecastingCrew;
use App\Models\RetailForecastingSupply;
use App\Models\RetailForecastingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Forecasting', (string) RetailForecastingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Forecasting', (string) RetailForecastingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Anchorlane', (string) RetailForecastingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Doha', (string) RetailForecastingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Forecasting', (string) RetailForecastingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Anchorlane', (string) RetailForecastingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
