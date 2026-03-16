<?php

namespace App\Filament\Resources\ZoneTypes;

use App\Enums\NavigationGroups;
use App\Filament\Resources\ZoneTypes\Schemas\ZoneTypeForm;
use App\Filament\Resources\ZoneTypes\Tables\ZoneTypesTable;
use App\Models\ZoneType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ZoneTypeResource extends Resource
{
    protected static ?string $model = ZoneType::class;

    protected static ?string $modelLabel = 'Jenis Kawasan';

    protected static ?string $pluralModelLabel = 'Data Jenis Kawasan';

    public static function getNavigationGroup(): ?string
    {
        return NavigationGroups::MASTER_DATA->value;
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    public static function form(Schema $schema): Schema
    {
        return ZoneTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ZoneTypesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListZoneTypes::route('/'),
            'create' => Pages\CreateZoneType::route('/create'),
            'edit' => Pages\EditZoneType::route('/{record}/edit'),
        ];
    }
}
