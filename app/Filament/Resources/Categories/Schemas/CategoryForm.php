<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Facades\Filament;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        
        return $schema
            ->components([
                TextInput::make('category_name')
                    ->autocapitalize('words')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull()
                    ->nullable(),
                TextInput::make('created_by')
                    ->required()
                    ->hidden()
                    ->numeric(),
                TextInput::make('updated_by')
                    ->required()
                    ->hidden()
                    ->numeric(),
            ]);
    }
}
