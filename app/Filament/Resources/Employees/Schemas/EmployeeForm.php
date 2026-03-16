<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use App\Models\Office;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 TextInput::make('first_name')
                    ->autocapitalize('words')
                    ->required(),
                TextInput::make('last_name')
                    ->autocapitalize('words')
                    ->required(),
                TextInput::make('employee_id')
                    ->required(),
                Select::make('office_id')
                    ->required()
                    ->label('Office designation')
                    ->options(Office::pluck('office_name','id'))
                    ->nullable(),
            ]);
    }
}
