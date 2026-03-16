<?php

namespace App\Filament\Resources\MiningPermits;

use App\Enums\NavigationGroups;
use App\Filament\Resources\MiningPermits\Pages\CreateMiningPermit;
use App\Filament\Resources\MiningPermits\Pages\EditMiningPermit;
use App\Filament\Resources\MiningPermits\Pages\ListMiningPermits;
use App\Filament\Resources\MiningPermits\Schemas\MiningPermitForm;
use App\Filament\Resources\MiningPermits\Tables\MiningPermitsTable;
use App\Models\MiningPermit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MiningPermitResource extends Resource
{
    protected static ?string $model = MiningPermit::class;

    protected static ?string $modelLabel = 'Izin Tambang';

    protected static ?string $pluralModelLabel = 'Data Izin Tambang';

    public static function getNavigationGroup(): ?string
    {
        return NavigationGroups::MASTER_DATA->value;
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    public static function form(Schema $schema): Schema
    {
        return MiningPermitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MiningPermitsTable::configure($table);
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
            'index' => ListMiningPermits::route('/'),
            'create' => CreateMiningPermit::route('/create'),
            'edit' => EditMiningPermit::route('/{record}/edit'),
        ];
    }
}
