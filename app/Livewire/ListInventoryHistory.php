<?php

namespace App\Livewire;

use App\Models\InventoryHistory;
use Filament\Actions\Concerns\InteractsWithActions;  
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Filament\Infolists\Contracts\HasInfolists;

class ListInventoryHistory extends Component implements HasInfolists, HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;

    public ?int $recordId = null;

    public function mount(): void
    {
        $this->recordId = request()->query('record');   // or request('record')
    }


    public function table(Table $table): Table
    {
        return $table
            ->query(
                InventoryHistory::where('inventory_id', $this->recordId)
            )
            ->columns([
                TextColumn::make('employee_id')
                ->label('Origin employee id'),
                TextColumn::make('assignment')
                ->formatStateUsing(function(string $state){
                        switch($state){
                            case 1:
                                echo 'Transferred';
                                break;
                            case 2:
                                echo 'Deployed';
                                break;
                            case 3:
                                echo 'Returned';
                                break;
                        }
                }),
                TextColumn::make('users.name'),
                TextColumn::make('description'),
                TextColumn::make('created_at')
                ->label('Date Assigned')
                ->dateTime('F j, Y'),
            ])
            ->filters([
                // ...
            ])
            ->recordActions([
                // ...
            ])
            ->toolbarActions([
                // ...
            ]);
    }



    public function render()
    {
        return view('livewire.list-inventory-history');
    }
}
