<?php

namespace App\Filament\Resources\Employees\Pages;

use App\Filament\Resources\Employees\EmployeeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

use Filament\Actions\Action;

use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists;
use Filament\Schemas\Schema;
use App\Models\Employee;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;

use Filament\Infolists\Components\TextEntry;
use Filament\Support\Enums\TextSize;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;

use App\Models\LogHistory;
use Filament\Notifications\Notification;

class ViewEmployee extends ViewRecord
{
    protected static string $resource = EmployeeResource::class;
    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::RectangleStack;
    
    public function infolist(Schema $schema): Schema
    { 
        return $schema->components([
                Section::make([

                TextEntry::make('fullname')
                ->color('secondary')
                ->label('Employee name')
                ->size(TextSize::Large)
                ->weight(FontWeight::Bold),

                TextEntry::make('employee_id')
                ->size(TextSize::Large)
                ->weight(FontWeight::Bold)
                ->copyable()
                ->tooltip('Copy employee id')
                ->copyMessage('Copied!'),

                TextEntry::make('office_designation.office_name')
                ->size(TextSize::Large)
                ->label('Company designation')
                ->weight(FontWeight::Bold)
                ]),
                
                RepeatableEntry::make('assignment')
                // Check every record if assigned is equal to one
                ->visible(fn ($record) => $record->item_assignment->every(fn ($a) => $a->assigned == 1))
                ->label('Items deployed')
                ->placeholder('No items deployed')
                ->schema([
                       TextEntry::make('inventory_details.item_name')->placeholder('No data'), 
                       TextEntry::make('date_assigned')->placeholder('No data')
                       ->dateTime('F j, Y'), 
                       TextEntry::make('date_returned')->placeholder('No data')
                       ->dateTime('F j, Y'),
                ])->grid(3)

                

        ]);
    }

    protected function getActions(): array
    {
        $inventory_list = DB::table('inventories')->leftjoin('inventory_assignments','inventories.id', '=', 'inventory_assignments.inventory_id')->where('assigned',1)->pluck('item_name', 'inventories.id');

        $location = DB::table('locations')->pluck('location_name', 'id');

        return [
            Action::make('Assign item')
                    ->color('success')
                    ->icon(Heroicon::UserPlus)
                    ->schema([
                            Select::make('inventory_id')
                                ->searchable()
                                ->label('Equipment name')
                                ->required()
                                ->options($inventory_list),
                            DatePicker::make('date_assigned')
                                ->closeOnDateSelection()
                                ->required(),
                            Select::make('location_id')
                                ->label('Item location')
                                ->required()
                                ->options($location),
                        ])
                    ->action(function (array $data, Employee $record): void {

                        date_default_timezone_set('Asia/Manila');

                        $created_date = strtotime($data['date_assigned']);
                        $date_format = date('Ymd',$created_date);
                        $data['assigned'] = 1;
                        $data['log_id'] = $date_format . $record->employee_id . $data['inventory_id'];
                        $employee_id_details = $record->employee_id;

                        $record->item_assignment()->create([
                            'inventory_id'       => $data['inventory_id'],
                            'date_assigned'      => $data['date_assigned'],
                            'user_id'            => auth()->id(),
                            'stock_in_date'      => now(),
                            'employee_id'        => $employee_id_details,
                            'assigned'           => $data['assigned'],
                            'created_by'         => auth()->id(),
                            'updated_by'         => auth()->id(),
                            'log_id'             => $data['log_id'],
                            'location_id'        => $data['location_id']
                        ]);

                        Notification::make()
                            ->title('Item assigned successfully')
                            ->success()
                            ->send();


                    })
                
        ];
    }

    

}
