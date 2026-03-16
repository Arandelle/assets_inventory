<?php

namespace App\Filament\Pages;
use Filament\Actions\Action;
use App\Models\Category;
use App\Models\Inventory;
use Filament\Pages\Page;

use Filament\Infolists\Infolist;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Actions\Concerns\InteractsWithActions;  
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Actions\Contracts\HasActions;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;

use Filament\Tables\Filters\TrashedFilter;


use BackedEnum;
use UnitEnum;

class CategoryDetails extends Page implements HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected string $view = 'filament.pages.category-details';
    protected static string $routePath = '/category-details/{category}';
    protected static bool $shouldRegisterNavigation = false;
    public ?Category $category = null;
    public ?int $category_id = null;


    public function mount(Category $category)
    {
         $this->category_id = request()->query('record') ?? $category->id;
    }


    public function table(Table $table): Table
    {
        return $table
            ->query(
                 Inventory::query()->where('category_id', $this->category_id)
                 ->leftJoin('inventory_assignments',  'inventories.id', '=', 'inventory_assignments.inventory_id')
                 ->select('inventories.*')
            )
            ->defaultSort('created_at', direction: 'desc')
            ->striped()
            ->filters([
                TrashedFilter::make(),
            ])
            ->columns([
                TextColumn::make('item_name')
                ->label('Item name')
                ->searchable()
                ->sortable(),

                TextColumn::make('inventory_assignment.created_at')
                ->label('Status')
                ->getStateUsing(function ($record) {
                    // Check if the relationship exists
                    return $record->inventory_assignment ? 'Deployed' : 'In stock';
                })
                ->sortable(),

                TextColumn::make('property_tag_no')
                ->label('Property tag no.')
                ->searchable()
                ->sortable()
                ->placeholder('No data'),
                TextColumn::make('serial_number')
                    ->searchable()
                    ->placeholder('No data'),
                TextColumn::make('item_value')
                    ->searchable()
                    ->formatStateUsing(function(string $state){
                    $value_format = number_format( $state ?? '0', 2, '.', ',');
                    echo '₱ '. $value_format;
                })
                ->sortable()->label('Item price'),
            ])
            ->recordUrl(
                fn (Inventory $record): string => route('filament.admin-dash.pages.view-inventory-details', ['record' => $record->id]),
            )
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn () => auth()->user()->role_id === 1) // show only for role 1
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