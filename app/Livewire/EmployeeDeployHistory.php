<?php

namespace App\Livewire;

use App\Models\InventoryAssignment;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class EmployeeDeployHistory extends TableWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => InventoryAssignment::query())
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
