<?php

namespace App\Filament\DeskWidgets;

use App\Models\UserRolesPropertyRecord;
use App\Models\UserRolesPropertyParty;
use App\Models\UserRolesPropertyCash;
use App\Models\UserRolesPropertyCrew;
use App\Models\UserRolesPropertySupply;
use App\Models\UserRolesPropertyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('User Roles Property', (string) UserRolesPropertyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · User Roles Property', (string) UserRolesPropertyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live party rows')->color('primary'),            Stat::make('Money · Keeltable', (string) UserRolesPropertyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Warsaw', (string) UserRolesPropertyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · User Roles Property', (string) UserRolesPropertySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Keeltable', (string) UserRolesPropertyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live diary rows')->color('primary'),
        ];
    }
}
