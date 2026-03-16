<?php

namespace App\Filament\Resources\EquipmentAssignments;

use App\Filament\Resources\EquipmentAssignments\Pages\CreateEquipmentAssignment;
use App\Filament\Resources\EquipmentAssignments\Pages\EditEquipmentAssignment;
use App\Filament\Resources\EquipmentAssignments\Pages\ListEquipmentAssignments;
use App\Filament\Resources\EquipmentAssignments\Pages\ReturnEquipmentAssignment;

use App\Filament\Resources\EquipmentAssignments\Schemas\EquipmentAssignmentForm;
use App\Filament\Resources\EquipmentAssignments\Tables\EquipmentAssignmentsTable;
use App\Models\InventoryAssignment;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EquipmentAssignmentResource extends Resource
{
    protected static ?string $model = InventoryAssignment::class;

    protected static ?string $navigationLabel = 'Inventory history';
    protected static string | UnitEnum | null $navigationGroup = 'Settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::RectangleStack;

    public static function getModelLabel(): string
    {
        return 'Inventory history';
    }


    public static function form(Schema $schema): Schema
    {
        return EquipmentAssignmentForm::configure($schema);
    }


    public static function table(Table $table): Table
    {
        return EquipmentAssignmentsTable::configure($table);
    }
    
    public static function getPages(): array
    {
        return [
            'index' => ListEquipmentAssignments::route('/'),
            'create' => CreateEquipmentAssignment::route('/create'),
            'edit' => EditEquipmentAssignment::route('/{record}/edit'),
        ];
    }
}
