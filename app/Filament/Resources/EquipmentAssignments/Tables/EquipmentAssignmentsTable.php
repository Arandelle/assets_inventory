<?php

namespace App\Filament\Resources\EquipmentAssignments\Tables;

use App\Filament\Resources\EquipmentAssignments\EquipmentAssignmentResource;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Action;

use Filament\Support\Icons\Heroicon;


use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\QueryBuilder;
use Filament\Tables\Filters\QueryBuilder\Constraints\BooleanConstraint;
use Filament\Tables\Filters\QueryBuilder\Constraints\DateConstraint;
use Filament\Tables\Filters\QueryBuilder\Constraints\NumberConstraint;
use Filament\Tables\Filters\QueryBuilder\Constraints\RelationshipConstraint;
use Filament\Tables\Filters\QueryBuilder\Constraints\RelationshipConstraint\Operators\IsRelatedToOperator;
use Filament\Tables\Filters\QueryBuilder\Constraints\SelectConstraint;
use Filament\Tables\Filters\QueryBuilder\Constraints\TextConstraint;

use App\Models\InventoryAssignment; 



class EquipmentAssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('inventory_details.item_name')
                    ->label('Inventory name')
                    ->searchable(),
                TextColumn::make('employee_assigned.fullname')
                    ->label('Assigned to')
                    ->searchable(),
                TextColumn::make('inventory_details.property_tag_no')
                    ->label('Property tag no.')
                    ->searchable(),
                TextColumn::make('assignee_details.name')
                    ->label('Assigned by')
                    ->searchable(),
                TextColumn::make('date_assigned')
                    ->label('Assigning date')                    
                    ->dateTime('F j, Y')
                    ->searchable(),
            ])
            ->recordActions([
                
                // EditAction::make()
                // ->visible( function(InventoryAssignment $record){
                //             return $record->assigned == 1;     
                // }),

                // Action::make('return item')
                // ->requiresConfirmation()
                // ->color('danger')
                // ->successNotificationTitle('Inventory returned')
                // ->icon(Heroicon::ArrowUturnLeft)
                // ->visible( function(InventoryAssignment $record){
                //             return $record->assigned == 1;     
                // })
                // ->action(function(InventoryAssignment $record){
                //         $record->assigned = 0;
                //         $record->save();
                // }),

            ])
            ->defaultSort('created_at', direction: 'desc')
            ->recordUrl(false)
            ->striped()
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()->role_id === 1) // show only for role 1
                    ->disabled(fn () => auth()->user()->role_id !== 1), // disable for others
                ]),
            ]);
    }


}
