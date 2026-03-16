<?php

namespace App\Livewire;

use Filament\Widgets\Widget;
use App\Models\Inventory;

class DeploymentOverview extends Widget
{
    protected string $view = 'livewire.deployment-overview';

    public $deployed;
    public $stocked_in;

    public function mount($category_id_value){

        $deployed = Inventory::where('category_id', $category_id_value)->where('inventory_assigned',1)->count();
        $this->deployed = $deployed;

        $stocked_in = Inventory::where('category_id', $category_id_value)->whereNull('inventory_assigned')->orWhere('inventory_assigned',0)->count();
        $this->stocked_in = $stocked_in;

    }


}
