<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use App\Models\Office;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UsersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            TextInput::make('first_name'),
            TextInput::make('last_name'),
            TextInput::make('employee_id')
                ->label('Employee id'),   
            TextInput::make('email')
                ->label('Employee email')
                ->email()
                ->required(),   
            Select::make('office_id')
                ->required()
                ->label('Office designation')
                ->options(Office::pluck('office_name','id'))
                ->nullable(),
            Select::make('role_id')
                ->required()
                ->label('Role type')
                ->options([
                    '1' => 'system-admin',
                    '2' => 'admin',
                    '3' => 'user',
                ]),

            TextInput::make('current_password')
                ->label('Current Password')
                ->password()
                ->visible(fn (string $operation) => $operation === 'edit')
                ->required(fn (string $operation) => $operation === 'edit')
                ->rule(function () {
                    return function (string $attribute, $value, $fail) {
                        if (! Hash::check($value, auth()->user()->password)) {
                            $fail('The current password is incorrect.');
                        }
                    };
                }),

            TextInput::make('password')
                ->label('New Password')
                ->password()
                ->minLength(8)
                ->required(fn (string $operation) => $operation === 'create')
                ->rule(fn ($state) => filled($state) ? ['confirmed'] : [])
                ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                ->dehydrated(fn ($state) => filled($state)),



            TextInput::make('password_confirmation')
                ->label('Confirm Password')
                ->password()
                ->required(fn (string $operation) => $operation === 'create')
                ->visible(fn (string $operation) => $operation !== 'view'),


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
