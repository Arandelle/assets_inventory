<?php

namespace App\Livewire;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;
use App\Models\Office;

class MostDeployed extends StatsOverviewWidget
{
    protected ?string $heading = 'Most deployed assets per company';

    protected function getStats(): array
    {


        $companies = DB::table('offices')->get();
        
        foreach($companies as $item){
             $list_stats[] = Stat::make('Total Assets for', '')
                            ->description($item->office_name)
                            ->color('red');
        }

        return $list_stats;
    }
}
