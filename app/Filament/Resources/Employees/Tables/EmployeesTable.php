<?php

namespace App\Filament\Resources\Employees\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

use Filament\Tables\Columns\TextColumn;

use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;

use Illuminate\Database\Eloquent\Model;
use Filament\Tables\Table;

use App\Models\Employee;
use App\Models\InventoryAssignment;
use App\Models\InventoryHistory;

use Filament\Forms\Components\TextInput;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Icons\Heroicon;
use Filament\Notifications\Notification;

class EmployeesTable
{
    
    public static function configure(Table $table): Table
    {

        $inventory_list = DB::table('inventories')->leftjoin('inventory_assignments','inventories.id', '=', 'inventory_assignments.inventory_id')
                ->whereNull('deleted_at')->whereNull('inventory_assigned')
                ->select('item_name', 'item_value' , 'inventories.id', 'property_tag_no')->get()->mapWithKeys(
                    function ($item) {
                        return [
                            $item->id => "{$item->item_name} - {$item->property_tag_no} - ₱{$item->item_value}"
                        ];
                    }
        );

        $location = DB::table('locations')->pluck('location_name', 'id');

        return $table
            ->columns([
                TextColumn::make('last_name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('first_name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('employee_id')
                    ->sortable()
                    ->searchable()
                    ->placeholder('No assigned yet'),
                TextColumn::make('office_designation.office_name')
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('Quick assign')
                ->icon('heroicon-o-document-check')
                ->color('success')
                ->modalHeading('Quick Assign Item to this employee')
                ->modalButton('Assign')
                ->visible(in_array(auth()->user()->role_id, [1, 2]))
                ->form([
                    Select::make('equipment')
                        ->label('Equipment')
                        ->options($inventory_list)
                        ->searchable()
                        ->required(),      
                    Select::make('location_set')
                        ->label('Location')
                        ->options($location)
                        ->searchable()
                        ->required(),           
                ])->action(
                    function(array $data, $record){
                        date_default_timezone_set('Asia/Manila');

                        $employee_data = $record->employee_id;
                        $date_format = date('Y-m-d');     
                        
                        InventoryAssignment::create([
                            'user_id' => auth()->id(),
                            'employee_id' => $employee_data,
                            'inventory_id' => $data['equipment'],
                            'log_id' => $date_format . $employee_data . $data['equipment'],
                            'date_assigned' => $date_format,
                            'location_id' => $data['location_set']
                        ]);

                        InventoryHistory::create([
                            'inventory_id' => $data['equipment'],
                            'employee_id' => $record->employee_id, 
                            'assignment' => 2,
                            'user_id' => auth()->id(),
                            'description' => 'Item assigned to ' . $record->fullname,
                        ]);

                        Notification::make()
                                ->title('item added to Employee, Successful.')
                                ->success()
                                ->send();
                        return;


                    }
                ),

                EditAction::make()
                ->visible(in_array(auth()->user()->role_id, [1, 2]))
                ->label('Edit Profile'),

            ])
            ->recordUrl(
                fn (Employee $record): string => route('filament.admin-dash.pages.employees.view', ['record' => $record->id]),
            )
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()->role_id === 1) // show only for role 1
                        ->disabled(fn () => auth()->user()->role_id !== 1), // disable for others
                    ForceDeleteBulkAction::make()->visible(fn () => auth()->user()->role_id === 1) // show only for role 1
                        ->disabled(fn () => auth()->user()->role_id !== 1), // disable for others
                    RestoreBulkAction::make()->visible(fn () => auth()->user()->role_id === 1) // show only for role 1
                        ->disabled(fn () => auth()->user()->role_id !== 1), // disable for others
                ]),
            ]);
    }
}
