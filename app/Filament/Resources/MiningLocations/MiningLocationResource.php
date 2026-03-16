<?php

namespace App\Filament\Resources\MiningLocations;

use App\Enums\NavigationGroups;
use App\Filament\Resources\MiningLocations\Pages\CreateMiningLocation;
use App\Filament\Resources\MiningLocations\Pages\EditMiningLocation;
use App\Filament\Resources\MiningLocations\Pages\ListMiningLocations;
use App\Filament\Resources\MiningLocations\Schemas\MiningLocationForm;
use App\Filament\Resources\MiningLocations\Tables\MiningLocationsTable;
use App\Models\MiningLocation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MiningLocationResource extends Resource
{
    protected static ?string $model = MiningLocation::class;

    protected static ?string $modelLabel = 'Lokasi Tambang';

    protected static ?string $pluralModelLabel = 'Data Lokasi Tambang';

    public static function getNavigationGroup(): ?string
    {
        return NavigationGroups::PETA_SPASIAL->value;
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    public static function form(Schema $schema): Schema
    {
        return MiningLocationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MiningLocationsTable::configure($table);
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
            'index' => ListMiningLocations::route('/'),
            'create' => CreateMiningLocation::route('/create'),
            'edit' => EditMiningLocation::route('/{record}/edit'),
        ];
    }
}
