<?php

namespace App\Filament\Resources\Employees\Pages;

use App\Filament\Resources\Employees\EmployeeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

use App\Models\LogHistory;
use App\Models\Employee;

class EditEmployee extends EditRecord
{
    protected static string $resource = EmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }


    protected function mutateFormDataBeforeSave(array $data): array
    {

        if ($this->record) {
            if ($data['first_name'] !== $this->record->first_name || $data['last_name'] !== $this->record->last_name ) {
                $data['fullname'] = $data['first_name'] . " " . $data['last_name'];
            }else{
                $data['fullname'] = $data['first_name'] . " " . $data['last_name'];
            }

        }

        return $data;
    }


    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
