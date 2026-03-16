<?php

namespace App\Filament\Resources\Locations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\Location;
use Filament\Tables\Columns\Summarizers\Count;
use Illuminate\Database\Query\Builder;

class LocationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(
                Location::query()
            )
            ->columns([
                TextColumn::make('location_name')
                    ->searchable(),

                TextColumn::make('description')
                    ->placeholder('No description added'),

                TextColumn::make('location_inventory_count')->counts('location_inventory')
                ->label('Items in-location'),

                TextColumn::make('creator_user.name')
                    ->numeric()
                    ->label('Encoded by')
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
                    ->dateTime('F j, Y; h:i A')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime('F j, Y; h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordUrl(false)
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()->role_id === 1) // show only for role 1
                    ->disabled(fn () => auth()->user()->role_id !== 1), // disable for others
                ]),
            ]);
    }
}
