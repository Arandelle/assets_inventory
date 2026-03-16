<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use BackedEnum;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\SummaryOfAssets;

class Dashboard extends Page 
{
    protected string $view = 'filament.pages.dashboard';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;
    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::Home;
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Assets Inventory System';


    public function getSubheading(): ?string
    {
        $auth_user = auth()->user();
        $role_id = match($auth_user->role_id){ 1 => 'System-admin', 2 => 'Admin', 3 => 'User' } ;

        return __("Welcome logged in as ". $role_id );
    }
    
    protected function getHeaderWidgets(): array
    {
        return [
            SummaryOfAssets::class,
            StatsOverview::class
        ];
    }

    



}
