<?php

namespace App\Livewire;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;
use App\Models\Office;

class SummaryPerCompany extends StatsOverviewWidget
{
    protected ?string $heading = 'Summary per companies';

    protected function getStats(): array
    {
        $logged_office = auth()->user()->office_id;

        

        $companies = DB::table('offices')->get();

        // $companies = DB::table('offices')->get();
       
        

        foreach($companies as $item){
             $list_stats[] = Stat::make('Total Assets for', '')
                            ->description($item->office_name)
                            ->color('red');
        }

        return $list_stats;
       
    }

    
    
}
