<?php 
namespace App\Filament\Resources\Inventories\Pages;

use App\Filament\Resources\Inventories\InventoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListInventories extends ListRecords
{
    protected static string $resource = InventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }


        // public function getTabs(): array
        // {
        //     return [
                
        //         // 'Total list' => Tab::make(),

        //         // 'In stock' => Tab::make()
        //         //             ->modifyQueryUsing(fn (Builder $query) =>
        //         //             $query->whereHas('inventory_description', fn ($q) => $q->whereNull('assigned')->whereNull('deleted_at'))
        //         // ),

        //         // 'Deployed' => Tab::make()
        //         //             ->modifyQueryUsing(fn (Builder $query) =>
        //         //             $query->whereHas('inventory_description', fn ($q) => $q->where('assigned', 1)->whereNull('deleted_at'))
        //         // ),
        //     ];
        // }
}
