<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AssetResource\Pages; // Pastikan ini sudah sesuai folder baru
use App\Models\Asset;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;


class AssetResource extends Resource
{
    protected static ?string $model = Asset::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Asset';
    protected static ?string $navigationGroup = 'OFFICE';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Aset IT')
                    ->schema([
                        Forms\Components\TextInput::make('item_name')->required()->label('Nama Barang'),
                        Forms\Components\Select::make('category_id')->relationship('category', 'name')->required()->label('Kategori'),
                        Forms\Components\TextInput::make('stock')->numeric()->required()->label('Jumlah Stok'),
                        Forms\Components\Textarea::make('description')->label('Keterangan'),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item_name')->label('Nama Barang')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category.name')->label('Kategori'),
                Tables\Columns\TextColumn::make('stock')->label('Stok')->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]); 
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAssets::route('/'),
            'create' => Pages\CreateAsset::route('/create'),
            'edit' => Pages\EditAsset::route('/{record}/edit'),
        ];
    }
}