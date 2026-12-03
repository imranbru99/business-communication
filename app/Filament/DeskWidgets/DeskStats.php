<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessCommunicationRecord;
use App\Models\BusinessCommunicationParty;
use App\Models\BusinessCommunicationCash;
use App\Models\BusinessCommunicationCrew;
use App\Models\BusinessCommunicationSupply;
use App\Models\BusinessCommunicationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Communication', (string) BusinessCommunicationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Communication', (string) BusinessCommunicationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Hearthpoint', (string) BusinessCommunicationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) BusinessCommunicationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Communication', (string) BusinessCommunicationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Hearthpoint', (string) BusinessCommunicationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
