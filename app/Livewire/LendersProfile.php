<?php

namespace App\Livewire;

use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Livewire\Component;

class LendersProfile extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public function render()
    {
        return view('livewire.lenders-profile');
    }


    public function lendersInfolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('category_name')
                    ->default('words')
                    ->required(),
            ]);
    }

}
