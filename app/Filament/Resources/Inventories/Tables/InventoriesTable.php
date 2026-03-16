<?php

namespace App\Filament\Resources\Inventories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Schemas\Components\Text;
use App\Models\Inventory;
use Filament\Tables\Columns\IconColumn;
use Filament\QueryBuilder\Constraints\TextConstraint;

use Filament\Actions\Action;
use Filament\Resources\Pages\Page;

class InventoriesTable
{

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('item_name')
                    ->placeholder('No name')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('inventory_assignment.created_at')
                ->label('Status')
                ->getStateUsing(function ($record) {
                    // Check if the relationship exists
                    return $record->inventory_assignment ? 'Deployed' : 'In stock';
                })
                ->sortable(),
                
                TextColumn::make('item_value')
                    ->numeric()
                    ->formatStateUsing(function(string $state){
                        $value_format = number_format( $state ?? '0', 2, '.', ',');
                        echo '₱ '. $value_format;
                    })
                ->sortable(),
                
                TextColumn::make('category.category_name')
                    ->numeric()
                    ->placeholder('No data')
                    ->sortable(),
                TextColumn::make('quantity')
                    ->placeholder('No quantity')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->numeric(),
                TextColumn::make('property_tag_no')
                    ->placeholder('Not yet set')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('serial_number')
                    ->placeholder('No data')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('creator_user.name')
                    ->numeric()
                    ->label('Encoded by')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('updated_user.name')
                    ->numeric()
                    ->label('Updated by')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Stocked in')
                    ->dateTime('F j, Y; h:i A')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime('M j, Y; h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make()
                ->label('Edit item'),
                DeleteAction::make()
                ->requiresConfirmation()
            ])
            ->recordUrl(
                fn (Inventory $record): string => route('filament.admin-dash.pages.view-inventory-details', ['record' => $record->id]),
            )
            ->defaultSort('created_at', direction: 'desc')
            ->striped()
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()->role_id === 1) // show only for role 1
                    ->disabled(fn () => auth()->user()->role_id !== 1), // disable for others

                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    Action::make('Print report')
                        ->color('success')
                        ->openUrlInNewTab(),
                ]),
            ]);            
    }
}
