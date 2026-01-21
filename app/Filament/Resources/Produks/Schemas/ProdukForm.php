<?php

namespace App\Filament\Resources\Produks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProdukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Fragrance Identity')
                    ->description('Essential identity and classification.')
                    ->icon('heroicon-o-information-circle')
                    ->columns(2)
                    ->schema([
                        TextInput::make('kode')
                            ->prefixIcon('heroicon-o-hashtag')
                            ->required(),
                        TextInput::make('nama')
                            ->prefixIcon('heroicon-o-shopping-bag')
                            ->required(),
                        TextInput::make('tipe')
                            ->prefixIcon('heroicon-o-sparkles')
                            ->placeholder('e.g. Eau de Parfum')
                            ->required(),
                        TextInput::make('jenis')
                            ->prefixIcon('heroicon-o-tag')
                            ->placeholder('e.g. Woody, Floral')
                            ->required(),
                        Textarea::make('deskripsi')
                            ->label('Story & Notes')
                            ->placeholder('Describe the fragrance narrative and sensory notes...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Market & Inventory')
                    ->description('Inventory levels and pricing strategies.')
                    ->icon('heroicon-o-currency-dollar')
                    ->columns(2)
                    ->schema([
                        TextInput::make('harga')
                            ->prefix('Rp')
                            ->required()
                            ->numeric(),
                        TextInput::make('stok')
                            ->prefixIcon('heroicon-o-archive-box')
                            ->required()
                            ->numeric(),
                    ]),

                Section::make('Visual Integrity')
                    ->description('Product imagery for the showcase.')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        FileUpload::make('image')
                            ->image()
                            ->disk('public')
                            ->directory('produk')
                            ->visibility('public')
                            ->imagePreviewHeight('250')
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
