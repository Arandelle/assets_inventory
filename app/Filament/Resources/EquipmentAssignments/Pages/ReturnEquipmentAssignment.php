<?php

namespace App\Filament\Resources\EquipmentAssignments\Pages;

use App\Filament\Resources\EquipmentAssignments\EquipmentAssignmentResource;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;

class ReturnEquipmentAssignment extends Page
{
    use InteractsWithRecord;

    protected static string $resource = EquipmentAssignmentResource::class;

    protected string $view = 'filament.resources.equipment-assignments.pages.return-equipment-assignment';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }
}
