<?php

namespace App\Filament\Resources\Inventories\Pages;

use App\Filament\Resources\Inventories\InventoryResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\LogHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; 

class CreateInventory extends CreateRecord
{
    protected static string $resource = InventoryResource::class;

    protected function getCreatedNotificationTitle(): ?string{
        return 'Inventory item listed';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $table_id = DB::table('inventories')->latest('id')->value('id');
        $next_id = $table_id + 1;

        $data['inventory_id'] = $next_id;

        // if (!empty($data['attachment'])) {
        //     $data['attachment'] = Storage::disk('public')->url($data['attachment']);
        // }
        
        // Write on log history
        LogHistory::create([
            'activity_log' => 'Inventory creation',
            'employee_id' => auth()->id(),
        ]);

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected static bool $canCreateAnother = false;
}
