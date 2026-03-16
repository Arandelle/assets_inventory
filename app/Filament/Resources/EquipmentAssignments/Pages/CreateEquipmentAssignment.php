<?php

namespace App\Filament\Resources\EquipmentAssignments\Pages;

use App\Filament\Resources\EquipmentAssignments\EquipmentAssignmentResource;
use Filament\Resources\Pages\CreateRecord;

use App\Models\LogHistory;
use App\Models\InventoryHistory;
use App\Models\Inventory;
use App\Models\Employee;

use Illuminate\Support\Facades\DB;

class CreateEquipmentAssignment extends CreateRecord
{
    protected static string $resource = EquipmentAssignmentResource::class;

    protected function getCreatedNotificationTitle(): ?string{
        return 'Inventory assigned';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        date_default_timezone_set('Asia/Manila');

        $created_date = strtotime($data['date_assigned']);
        $date_format = date('Ymd',$created_date);

        $data['user_id'] = auth()->id();
        $data['assigned'] = 1;
        $data['log_id'] = $date_format . $data['employee_id'] . $data['inventory_id'];

 
        // Write on log history
        LogHistory::create([
            'activity_log' => 'Equipment assignment made',
            'employee_id' => auth()->id(),
        ]);

        $selected_inventory = Inventory::where('id',$data['inventory_id'])->first();
        $selected_inventory->inventory_assigned = 1;
        $selected_inventory->save();

        $employee_name = Employee::where('employee_id', $data['employee_id'])->first();

        InventoryHistory::create([
                'inventory_id' => $data['inventory_id'],
                'employee_id' => $data['employee_id'], 
                'assignment' => 2,
                'user_id' => auth()->id(),
                'description' => 'Item assigned to ' . $employee_name->first_name . " " . $employee_name->last_name,
        ]);

        DB::table('inventories')->select('location_id')->where('id', $data['inventory_id'])->update(['location_id' => $data['location_id'] ]);

        return $data;
    }


    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected static bool $canCreateAnother = false;
}
