<?php

namespace App\Filament\Resources\Offices\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\Office; 

class OfficesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query( Office::query()
                        ->withCount('office_details')
            )
            ->columns([
                TextColumn::make('office_name')
                    ->searchable(),
                TextColumn::make('description')
                    ->placeholder('No description added')
                    ->sortable(),
                TextColumn::make('creator_user.name')
                    ->numeric()
                    ->label('Encoded by')
                    ->sortable(),
                TextColumn::make('office_details_count')
                ->label('Number of employees'),
                TextColumn::make('updated_user.name')
                    ->numeric()
                    ->label('Updated by')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                // TextColumn::make('office_total_acquisition'),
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
            ->recordActions([
                EditAction::make(),
            ])
            ->recordUrl(false)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()->role_id === 1) // show only for role 1
                    ->disabled(fn () => auth()->user()->role_id !== 1) // disable for others,
                ]),
            ]);
    }
}
