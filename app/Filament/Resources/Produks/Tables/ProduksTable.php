<?php

namespace App\Filament\Resources\Produks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Container\Attributes\DB;
use Filament\Actions\DeleteAction;

class ProduksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Collection')
                    ->disk('public')
                    ->square()
                    ->size(50),
                TextColumn::make('nama')
                    ->label('Fragrance')
                    ->description(fn ($record) => $record->kode)
                    ->weight('bold')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('deskripsi')
                    ->label('Description')
                    ->wrap()
                    ->limit(50)
                    ->toggleable(),
                TextColumn::make('tipe')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('jenis')
                    ->label('Family')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('harga')
                    ->money('idr')
                    ->weight('bold')
                    ->color('primary'),
                TextColumn::make('stok')
                    ->icon('heroicon-m-archive-box')
                    ->iconColor('gray')
                    ->numeric()
                    ->alignCenter(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}