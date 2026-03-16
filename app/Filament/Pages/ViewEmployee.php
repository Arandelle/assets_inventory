<?php

namespace App\Filament\Pages;

//  Models
use App\Models\Employee;
use App\Models\InventoryAssignment;
use App\Models\Inventory;
use App\Models\InventoryHistory;

// Support
use Filament\Support\Icons\Heroicon;
use Filament\Support\Enums\TextSize;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\Facades\DB;

// Forms
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

// Infolist
use Filament\Infolists\Infolist;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Components\TextEntry;

// Schemas
use Filament\Schemas\Contracts\HasSchemas; 
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

// Actions
use Filament\Actions\Concerns\InteractsWithActions;  
use Filament\Actions\Contracts\HasActions;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;

// Tables
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\CreateAction;

use BackedEnum;
use UnitEnum;

use Filament\Notifications\Notification;

use Livewire\Component;
use App\Filament\Resources\EmployeeResource;

use App\Filament\Resources\EquipmentAssignments\Pages\CreateEquipmentAssignment;


class ViewEmployee extends Page implements HasInfolists, HasSchemas, HasActions, HasTable
{
    use InteractsWithInfolists;
    use InteractsWithSchemas;
    use InteractsWithTable;
    use InteractsWithActions;

    protected static ?string $slug = 'employees/view';
    protected static string $resource = EmployeeResource::class;
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $title = 'Employee deployment';
    protected string $view = 'filament.pages.view-employee';
    protected static string | UnitEnum | null $navigationGroup = 'Employees';
    public ?Employee $employee = null;


    public function getActiveNavigationItem(): ?string
    {
        return route('filament.admin-dash.resources.employees.index');
    }

    public function mount(Employee $employee): void
    {
        $id = request()->query('record'); 
        $this->employee = Employee::findOrFail($id);
    }


    protected function getHeaderActions(): array
    {
         $inventory_list = DB::table('inventories')->leftjoin('inventory_assignments','inventories.id', '=', 'inventory_assignments.inventory_id')
                ->whereNull('deleted_at')->whereNull('inventory_assigned')
                ->select('item_name', 'item_value' , 'inventories.id', 'property_tag_no')->get()->mapWithKeys(
                    function ($item) {
                        return [
                            $item->id => "{$item->item_name} | {$item->property_tag_no} | ₱{$item->item_value}"
                        ];
                    }
        );

        $location = DB::table('locations')->pluck('location_name', 'id');

        return [
            Action::make('Assign inventory')
                ->modalHeading('Assign Item to this employee')
                ->modalButton('Assign')
                ->icon('heroicon-o-document')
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
                    DatePicker::make('date_assigned')
                        ->closeOnDateSelection()
                        ->required(),   
                ])->action(
                    function(array $data){
                        date_default_timezone_set('Asia/Manila');
                        $employee_data = $this->employee->employee_id;
                        $date_format = $data['date_assigned'];   
                        
                        InventoryAssignment::create([
                            'user_id' => auth()->id(),
                            'employee_id' => $employee_data,
                            'inventory_id' => $data['equipment'],
                            'log_id' => $date_format . $employee_data . $data['equipment'],
                            'date_assigned' => $date_format,
                            'location_id' => $data['location_set'],
                        ]);

                        DB::table('inventories')->where('id',$data['equipment'])->update([
                            'inventory_assigned' => 1
                        ]);

                        InventoryHistory::create([
                            'inventory_id' => $data['equipment'],
                            'employee_id' => $this->employee->employee_id, 
                            'assignment' => 2,
                            'user_id' => auth()->id(),
                            'description' => 'Item assigned to ' . $this->employee->fullname,
                        ]);

                        Notification::make()
                                ->title('item added to Employee, Successfully.')
                                ->success()
                                ->send();
                        return;

                    }
                ),
            // ->url(fn(): string => route('filament.admin-dash.resources.equipment-assignments.create'))
            
    
            Action::make('Print report')
                ->color('success')
                ->icon('heroicon-o-printer')
                ->url(fn ($record) => route('employees.print', ['employee' => $this->employee->id]))
            ->openUrlInNewTab(),

            Action::make('Delete')
                ->visible(
                    in_array(auth()->user()->role_id, [1, 2]) &&
                    InventoryAssignment::where('employee_id', $this->employee->employee_id)->count() === 0
                )
                ->requiresConfirmation()
                ->color('danger')
                ->icon('heroicon-o-trash')
                ->action(function () {                    
                    $assignmentsCount = InventoryAssignment::where('employee_id', $this->employee->employee_id)->count();
                    if($assignmentsCount == 0 ){
                        $this->employee->delete();
                        Notification::make()
                            ->title('Employee deleted successfully.')
                            ->warning()
                            ->send();
                           return $this->redirect(route('filament.admin-dash.resources.employees.index'));
                    }
                    Notification::make()
                        ->title('Cannot Delete Employee, Transfer item first.')
                        ->warning()
                        ->send();
                    return;
            }),

        ];
    }


    public function employeeInfoList(Schema $schema): Schema
    {
        return $schema
            ->record($this->employee)
            ->columns(2)
            ->components([

                Section::make('Employee profile')
                ->schema([
                    TextEntry::make('fullname')
                    ->weight(FontWeight::Bold),
                    TextEntry::make('employee_id')
                    ->weight(FontWeight::Bold),
                    TextEntry::make('office_designation.office_name')
                    ->label('Office')
                    ->weight(FontWeight::Bold),
                ])
                ->columns(2)
                ->icon(Heroicon::UserCircle),


                Section::make('Item details')->schema([
                    TextEntry::make('Total items deployed')
                    ->state(function ($record) {
                        return $record->inventory_assignment_details ? "₱ " . number_format( $record->inventory_assignment_details->sum('item_value') ?? '0', 2, '.', ',' ) : 0;
                    })
                    ->weight(FontWeight::Bold),
                ])->icon(HeroIcon::InformationCircle)


            ]);
    }

    public function table(Table $table): Table
    {
        $location = DB::table('locations')->pluck('location_name', 'id');

        return $table
            ->query(
                fn () => Inventory::query()
                    ->join('inventory_assignments', 'inventories.id', '=', 'inventory_assignments.inventory_id')
                    ->where('inventory_assignments.employee_id', $this->employee->employee_id)
                    ->select('inventories.*', 'inventory_assignments.employee_id')
            )
            
            ->columns([
                TextColumn::make('item_name')
                ->sortable()
                ->label('Assigned item')
                ->placeholder('error no data'),

                TextColumn::make('item_value')
                ->sortable()
                ->placeholder('error no data')
                ->formatStateUsing(function(string $state){
                        $value_format = $state == 0 ? 'Inclusion' : '₱ ' . number_format( $state ?? '0', 2, '.', ',' );
                        echo $value_format;
                }),
                TextColumn::make('property_tag_no')
                ->sortable()
                ->placeholder('no property tag set yet'),

                TextColumn::make('inventory_description.date_assigned')
                ->sortable()
                ->label('Assigning date')
                ->dateTime('F j, Y')
                ->placeholder('error no data'),
            ])
            ->filters([
                // ...
            ])
            ->recordUrl(
                fn (Inventory $record): string => route('filament.admin-dash.pages.view-inventory-details', ['record' => $record->id]),
            )
            ->recordActions([
                
                Action::make('Transfer item')
                ->visible(in_array(auth()->user()->role_id, [1, 2]))
                ->icon(Heroicon::ArrowUturnLeft)
                ->schema([
                       Select::make('employee_data')
                        ->label('Employee')
                        ->options(Employee::pluck('fullname','employee_id')->toArray())
                        ->searchable()
                        ->required(),

                        Select::make('location_set')
                        ->label('Location')
                        ->options($location)
                        ->searchable(), 
                    
                ])->action(function (array $data, $record): void {
                        
                        // Set timezone for saving
                        date_default_timezone_set('Asia/Manila');

                        // form values
                        $employee_id = $data['employee_data'];

                        // Assignment 
                        $assignment = InventoryAssignment::where('inventory_id', $record->id)
                            ->where('employee_id', $this->employee->employee_id)
                            ->first();

                        $employee = Employee::where('employee_id',$employee_id)->first();

                        $employee_name = $employee->fullname;

                        $update_location = $data['location_set'] ?? '';

                        InventoryHistory::create([
                                'inventory_id' => $record->id,
                                'employee_id' => $this->employee->employee_id, 
                                'assignment' => 1,
                                'user_id' => auth()->id(),
                                'description' => 'Item transfer from ' . $this->employee->fullname . ' to ' . $employee_name,
                        ]);

                        $assignment->update([        
                            'user_id' => auth()->id(),
                            'employee_id' => $employee_id,
                            'date_assigned' => date('Y-m-d'),
                            'location_id' => $update_location
                        ]);

                        Notification::make()
                            ->title('item transferred to '. $employee_name .', Successful.')
                            ->success()
                            ->send();
                        return;


                })
            ]);
    }

}
