<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;
use Filament\Support\Enums\TextSize;

class SummaryOfAssets extends StatsOverviewWidget
{
    protected ?string $heading = 'Summary of Assets';


    public static function canView(): bool
    {
        return auth()->user()->role_id === 1 || 2;
    }

    protected function getStats(): array
    {

        $total_assets = DB::table('inventories')->sum('item_value');
        $total_assets_format = number_format($total_assets, 2, '.', ',');

        $total_deployed = DB::table('inventories')->leftJoin('inventory_assignments', 'inventories.id', '=', 'inventory_assignments.inventory_id')->whereNotNull('user_id')->sum('item_value');

        $total_deployed_format = number_format( $total_deployed ?? '0', 2, '.', ',');

        return [
            Stat::make('Total Company Assets', '₱ ' . $total_assets_format)
                ->color('red'),
                
            Stat::make('Deployed Assets', '₱ ' . $total_deployed_format)
                ->color('red'),
        ];


        
    }
}
