<?php

namespace App\Filament\Pages;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;

use BackedEnum;
use UnitEnum;

use Filament\Support\Icons\Heroicon;

use App\Models\Inventory;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Infolists\Components\TextEntry;
use Filament\Support\Enums\TextSize;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Actions\DeleteAction;
use Filament\Infolists\Infolist;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Actions\Concerns\InteractsWithActions;  
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Actions\Contracts\HasActions;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Infolists\Components\ImageEntry;
use Filament\Actions\EditAction;

use Filament\Schemas\Components\Utilities\Get;


use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use Livewire\Component;

class ViewInventoryDetails extends Page implements HasInfolists, HasSchemas, HasActions, HasTable
{
    use InteractsWithInfolists;
    use InteractsWithSchemas;
    use InteractsWithTable;
    use InteractsWithActions;


    protected string $view = 'filament.pages.view-inventory-details';
    protected static string $resource = InventoryResource::class;
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $title = '';
    public ?Inventory $inventory;
     

    public function mount(Inventory $inventory): void
    {
        $id = request()->query('record'); // or route('record') depending on your setup
        $this->inventory = Inventory::findOrFail($id);
    }

    
    public function inventoryInfoList(Schema $schema): Schema
    {
        return $schema
            ->record($this->inventory)
            ->columns(2)
            ->components([

                Section::make('Inventory details')
                ->schema([
                    TextEntry::make('item_name')
                    ->weight(FontWeight::Bold),

                    TextEntry::make('item_value')
                    ->numeric()
                    ->formatStateUsing(function(string $state){
                        $value_format = $state == 0 ? 'Inclusion/Free' : '₱ '. number_format( $state ?? '0', 2, '.', ',');
                        return $value_format;
                    })
                    ->weight(FontWeight::Bold),

                     TextEntry::make('description')
                    ->badge()
                    ->label('Item description')
                    ->placeholder('No description'),

                    TextEntry::make('serial_number')
                    ->placeholder('No serial number')
                    ->weight(FontWeight::Bold),

                    TextEntry::make('category.category_name')
                    ->badge()
                    ->weight(FontWeight::Bold),
                    
                    TextEntry::make('property_tag_no')
                    ->placeholder('No tag yet')
                    ->weight(FontWeight::Bold)
                    ->copyable()
                    ->copyMessage('Copied!')
                    ->copyMessageDuration(1500),

                    TextEntry::make('created_at')
                    ->label('Stocked in date')
                    ->dateTime('F j, Y; h:i A')
                    ->weight(FontWeight::Bold),

                    TextEntry::make('location_name.location_name')
                    ->badge()
                    ->label('Current Location')
                    ->placeholder('Not yet set')

                   
                ])
                ->columns(2)    
                ->icon(Heroicon::Document),

                Section::make('Additional Information')->schema([
                    ImageEntry::make('attachment')
                    ->label('Reference image')
                    ->height('13rem')   
                    ->width('auto') 
                    ->disk('public') 
                    ->visibility('public')
                    ->getStateUsing(fn ($record) => 
                        Str::startsWith($record->attachment, ['http://', 'https://'])
                            ? $record->attachment
                            : url('storage/' . ltrim($record->attachment, '/'))
                    )
                    ->hidden(fn ($record) => blank($record->attachment)),

                    TextEntry::make('no_attachment')
                    ->label('Item image')
                    ->getStateUsing(fn ($record) => 'No image uploaded')
                    ->hidden(fn ($record) => ! blank($record->attachment))
                    ->weight(FontWeight::Medium),
                ])


            ]);
    }

    

}
