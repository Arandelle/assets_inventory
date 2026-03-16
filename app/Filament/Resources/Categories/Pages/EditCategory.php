<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Models\LogHistory;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;


    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }


    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['user_id'] = auth()->id();
        $edited_detail = $data['category_name'];

        // Write on log history
        LogHistory::create([
            'activity_log' => 'Edit on Category, ' . $edited_detail,
            'employee_id' => auth()->id(),
        ]);

        return $data;
    }

    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
