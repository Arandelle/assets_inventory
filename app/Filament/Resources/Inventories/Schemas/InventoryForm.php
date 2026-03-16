<?php

namespace App\Filament\Resources\Inventories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use app\Models\Category;
use Filament\Forms\Components\FileUpload;


use Illuminate\Support\Facades\DB;

class InventoryForm
{
    public static function configure(Schema $schema): Schema
    {
      
        return $schema
            ->components([
                TextInput::make('item_name')
                    ->required(),
                TextInput::make('item_value')
                    ->required()
                    ->numeric(),                 
                Select::make('category_id')
                    ->options(Category::pluck('category_name','id'))
                    ->searchable()
                    ->required(),
                TextInput::make('description'),    
                TextInput::make('property_tag_no')
                    ->string(),    
                TextInput::make('serial_number'),
                TextInput::make('created_by')
                    ->hidden()
                    ->numeric(),
                TextInput::make('updated_by')
                    ->hidden()
                    ->numeric(),
                FileUpload::make('attachment')     
                ->disk('public')
                ->image()
                ->directory('uploads/attachments')    
            ]);
            
    }
}
