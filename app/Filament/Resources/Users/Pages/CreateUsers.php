<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UsersResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\LogHistory;

class CreateUsers extends CreateRecord
{
    protected static string $resource = UsersResource::class;

    protected function getCreatedNotificationTitle(): ?string{
        return 'User account created';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();
        
        $data['name'] = $data['first_name'] . " " . $data['last_name'];

        // Write on log history
        LogHistory::create([
            'activity_log' => 'user account creation',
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
