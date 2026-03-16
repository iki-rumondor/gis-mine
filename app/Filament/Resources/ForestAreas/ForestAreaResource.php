<?php

namespace App\Filament\Resources\ForestAreas;

use App\Enums\NavigationGroups;
use App\Filament\Resources\ForestAreas\Pages\CreateForestArea;
use App\Filament\Resources\ForestAreas\Pages\EditForestArea;
use App\Filament\Resources\ForestAreas\Pages\ListForestAreas;
use App\Filament\Resources\ForestAreas\Schemas\ForestAreaForm;
use App\Filament\Resources\ForestAreas\Tables\ForestAreasTable;
use App\Models\ForestArea;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ForestAreaResource extends Resource
{
    protected static ?string $model = ForestArea::class;

    protected static ?string $modelLabel = 'Layer Kawasan';

    protected static ?string $pluralModelLabel = 'Layer Kawasan';

    protected static ?string $navigationLabel = 'Layer Kawasan';

    public static function getNavigationGroup(): ?string
    {
        return NavigationGroups::PETA_SPASIAL->value;
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    public static function form(Schema $schema): Schema
    {
        return ForestAreaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ForestAreasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListForestAreas::route('/'),
            'create' => CreateForestArea::route('/create'),
            'edit' => EditForestArea::route('/{record}/edit'),
        ];
    }
}
