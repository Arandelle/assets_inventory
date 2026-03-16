<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\Category;
use Filament\Actions\Action;


class CategoriesTable
{

    public static function configure(Table $table): Table
    {
        return $table
            ->query(
                Category::query()
                ->withCount('total_category_item')
            )
            ->columns([
                TextColumn::make('id')
                    ->label('Category number'),
                TextColumn::make('category_name')
                    ->searchable(),
                TextColumn::make('description')
                    ->placeholder('No description added'),
                TextColumn::make('total_category_item_count'),
                TextColumn::make('user_creator.name')
                    ->numeric()
                    ->label('Encoded by')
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
                
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->recordUrl(
                fn (Category $record): string => route('filament.admin-dash.pages.category-details', ['record' => $record->id] )
            )
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()->role_id === 1) // show only for role 1
                    ->disabled(fn () => auth()->user()->role_id !== 1), // disable for others
                ]),
            ]);
    }
}
