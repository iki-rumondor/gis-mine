<?php

namespace App\Filament\Resources\Reports\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class ReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('reporter_name')
                    ->label('Nama Pelapor')
                    ->required()
                    ->disabled(),
                TextInput::make('contact')
                    ->label('Kontak')
                    ->required()
                    ->disabled(),
                TextInput::make('latitude')
                    ->label('Latitude')
                    ->required()
                    ->numeric()
                    ->disabled(),
                TextInput::make('longitude')
                    ->label('Longitude')
                    ->required()
                    ->numeric()
                    ->disabled(),
                Textarea::make('description')
                    ->label('Teks Laporan')
                    ->required()
                    ->columnSpanFull()
                    ->disabled(),
                FileUpload::make('photo_path')
                    ->label('Foto Bukti')
                    ->image()
                    ->disabled(),
                Select::make('status')
                    ->label('Status Laporan')
                    ->options(['pending' => 'Menunggu Verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
