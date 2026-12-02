<?php

namespace App\Filament\DeskWidgets;

use App\Models\Referral;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Referrals', (string) Referral::query()->count())
                ->description('Referrallog records')
                ->color('primary'),
        ];
    }
}
