<?php

namespace App\Filament\Resources\EquipmentAssignments\Pages;

use App\Filament\Resources\EquipmentAssignments\EquipmentAssignmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListEquipmentAssignments extends ListRecords
{
    protected static string $resource = EquipmentAssignmentResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         CreateAction::make(),
    //     ];
    // }

    // public function getTabs(): array
    // {
    //     return [
    //         'Deployed' => Tab::make()
    //             ->modifyQueryUsing(fn (Builder $query) => $query->where('assigned', 1)),
    //         'Returned' => Tab::make()
    //             ->modifyQueryUsing(fn (Builder $query) => $query->where('assigned', 0)),
    //     ];
    // }


}
