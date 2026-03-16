<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

use app\Models\Inventory;
use app\Models\Category;
use app\Models\Office;
use app\Models\User;
use app\Models\Location;
use app\Models\Employee;

class StatsOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Listings';
    
    protected function getStats(): array
    {
        $inventory_total = Inventory::whereNull('deleted_at')->count();
        $category_total = Category::whereNull('deleted_at')->count();
        $office_total = Office::whereNull('deleted_at')->count();
        $user_total = User::where('created_at', '!=', null)->count();
        $location_total = Location::whereNull('deleted_at')->count();
        $employee_total = Employee::whereNull('deleted_at')->count();

        
        $recent_inventory = Inventory::whereNull('deleted_at')->orderby('created_at','desc')->first();
        $recent_category = Category::whereNull('deleted_at')->orderby('created_at','desc')->first();
        $recent_office = Office::whereNull('deleted_at')->orderby('created_at','desc')->first();
        $recent_user = User::orderby('created_at','desc')->first();
        $recent_location = Location::whereNull('deleted_at')->orderby('created_at','desc')->first();
        $recent_employee = Employee::whereNull('deleted_at')->orderby('created_at','desc')->first();


        if($recent_inventory == true){
            $recent_inventory = Inventory::where('deleted_at',null)->orderby('created_at','desc')->first()->item_name;
            $label_color_inventory = 'success';
        }else{
            $recent_inventory = 'No data';
            $label_color_inventory = 'danger';
        }

        if($recent_category == true){
            $recent_category = Category::where('deleted_at',null)->orderby('created_at','desc')->first()->category_name;
            $label_color_category = 'success';
        }else{
            $recent_category = 'No data';
            $label_color_category = 'danger';
        }

        if($recent_office == true){
            $recent_office = Office::where('deleted_at',null)->orderby('created_at','desc')->first()->office_name;
            $label_color_office = 'success';
        }else{
            $recent_office = 'No data';
            $label_color_office = 'danger';
        }

        if($recent_location == true){
            $recent_location = Location::where('deleted_at',null)->orderby('created_at','desc')->first()->location_name;
            $label_color_location = 'success';
        }else{
            $recent_location = 'No data';
            $label_color_location = 'danger';
        }

        if($recent_user == true){
            $recent_user = User::orderby('created_at','desc')->first()->name;
            $label_color_user = 'success';
        }else{
            $recent_user = 'No data';
            $label_color_user = 'danger';
        }

        if($recent_employee == true){
            $recent_employee = Employee::where('deleted_at',null)->orderby('created_at','desc')->first()->fullname;
            $label_color_employee = 'success';
        }else{
            $recent_employee = 'No data';
            $label_color_employee = 'danger';
        }

    
        return [
            Stat::make('Total Inventory', $inventory_total)
                ->description('Recent inventory: '. $recent_inventory)
                ->color($label_color_inventory),

            Stat::make('Total Category', $category_total)
                ->description('Recent category: '. $recent_category )
                ->color($label_color_category),

            Stat::make('Registered users', $user_total)
                ->description('Recent user: ' . $recent_user)
                ->color($label_color_employee),  

            Stat::make('Total Companies', $office_total)
                ->description('Recent listing: '. $recent_office)
                ->color($label_color_office),

            Stat::make('Total Locations', $location_total)
                ->description('Recent location: '. $recent_location)
                ->color($label_color_location),

            Stat::make('Total Employees', $employee_total)
                ->description('Recent registered: '. $recent_employee)
                ->color($label_color_employee),

        ];
    }

    public function getColumns(): int | array
    {
        return 3;
    }

}
