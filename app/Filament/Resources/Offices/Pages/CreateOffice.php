<?php

namespace App\Filament\Resources\Offices\Pages;

use App\Filament\Resources\Offices\OfficeResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\LogHistory;

class CreateOffice extends CreateRecord
{
    protected static string $resource = OfficeResource::class;

    protected function getCreatedNotificationTitle(): ?string{
        return 'Category created';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        // Write on log history
        LogHistory::create([
            'activity_log' => 'Office creation',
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
