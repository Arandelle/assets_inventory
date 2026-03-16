<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use BackedEnum;
use UnitEnum;
use Filament\Support\Icons\Heroicon;
use App\Models\User;

class LogHistory extends Page
{
    protected string $view = 'filament.pages.log-history';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::RectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'System Settings';

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->role_id === 1;
    }
    
}
