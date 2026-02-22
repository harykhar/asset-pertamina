<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;
    protected static ?string $navigationGroup = 'OFFICE';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Kategori Barang';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Kategori')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Kategori')
                            ->required()
                            ->unique(ignoreRecord: true),
                        
                        Forms\Components\Toggle::make('can_be_loaned')
                            ->label('Bisa Dipinjam?')
                            ->helperText('Jika aktif, barang dalam kategori ini akan muncul di form peminjaman user.')
                            ->default(true),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Kategori')
                    ->searchable(),

                // PERBAIKAN DI SINI: Biar kalau OFF muncul icon silang merah
                Tables\Columns\IconColumn::make('can_be_loaned')
                    ->label('Izin Pinjam')
                    ->boolean() // Ini wajib ada biar dia tahu ini true/false
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger') // Warna merah kalau OFF
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            // Sesuai screenshot folder kamu
            'index' => Pages\ManageCategories::route('/'),
        ];
    }
}