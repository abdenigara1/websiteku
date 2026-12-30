<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('nama')
                    ->label('Nama Produk')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Masukkan nama produk'),

                Textarea::make('deskripsi')
                    ->label('Deskripsi Produk')
                    ->rows(4)
                    ->columnSpanFull()
                    ->placeholder('Masukkan deskripsi produk'),

                TextInput::make('harga')
                    ->label('Harga Produk')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->minValue(0),

                TextInput::make('stok')
                    ->label('Stok Produk')
                    ->numeric()
                    ->integer()
                    ->required()
                    ->minValue(0),

                FileUpload::make('gambar')
                    ->label('Foto Produk')
                    ->image()
                    ->disk('public')
                    ->directory('products')
                    ->visibility('public')
                    ->imageEditor()
                    ->columnSpanFull(),

            ]);
    }
}