<?php

namespace App\Filament\Resources\Locations\Pages;

use App\Filament\Resources\Locations\LocationResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\LogHistory;

class CreateLocation extends CreateRecord
{
    protected static string $resource = LocationResource::class;

    protected function getCreatedNotificationTitle(): ?string{
        return 'Location created';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        // Write on log history
        LogHistory::create([
            'activity_log' => 'Location created',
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
