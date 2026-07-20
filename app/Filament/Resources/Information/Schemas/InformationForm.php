<?php

namespace App\Filament\Resources\Information\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class InformationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Informasi')
                    ->required()
                    ->maxLength(255),

                RichEditor::make('content')
                    ->label('Isi Informasi')
                    ->required()
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Publikasikan ke Landing Page')
                    ->default(true)
                    ->required(),
            ]);
    }
}
