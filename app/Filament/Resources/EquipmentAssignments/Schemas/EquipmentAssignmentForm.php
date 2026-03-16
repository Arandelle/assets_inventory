<?php

namespace App\Filament\Resources\EquipmentAssignments\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

use App\Models\User;
use App\Models\Employee;
use App\Models\Inventory;
use App\Models\InventoryAssignment;

use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;

class EquipmentAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {

        $inventory_list = DB::table('inventories')->leftjoin('inventory_assignments','inventories.id', '=', 'inventory_assignments.inventory_id')->whereNull('deleted_at')->select('item_name', 'item_value' , 'inventories.id', 'property_tag_no')->get()->mapWithKeys(
            function ($item) {
                return [
                    $item->id => "{$item->item_name} | $item->property_tag_no  | ₱{$item->item_value}"
                ];
            });

        $location = DB::table('locations')->pluck('location_name', 'id');
    
        return $schema->schema([
              Section::make('Inventory information')
                ->columns(3) 
                ->columnSpanFull() 
                ->schema([
                    Select::make('inventory_id')
                    ->label('Equipment name')
                    ->required()
                    ->options($inventory_list)
                    ->searchable(),
                    Select::make('employee_id')
                        ->label('Employee assign')
                        ->required()
                        ->searchable()
                        ->options(Employee::pluck('fullname','employee_id')),
                    DatePicker::make('date_assigned')
                        ->closeOnDateSelection()
                        ->required(),
                    Select::make('location_id')
                        ->label('Item location')
                        ->required()
                        ->options($location),
                    TextInput::make('user_id')
                        ->hidden()
                        ->numeric(),
                    TextInput::make('log_id')
                        ->hidden(),
                ])
        ]);
    }

    
}
