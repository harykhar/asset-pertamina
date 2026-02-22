<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    public static function canViewAny(): bool
    {
        return in_array(auth()->user()->role, ['super_admin', 'admin']);
    }

    protected static ?string $navigationGroup = 'OFFICE';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form {
    return $form->schema([
        \Filament\Forms\Components\Card::make()->schema([
            \Filament\Forms\Components\TextInput::make('name')->required()->label('Nama Kategori'),
        ])
    ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            \Filament\Tables\Columns\TextColumn::make('name')
                ->label('Nama Kategori')
                ->icon('heroicon-o-tag') // Tambah ikon biar keren
                ->searchable()
                ->sortable(),
            \Filament\Tables\Columns\TextColumn::make('created_at')
                ->label('Dibuat Pada')
                ->dateTime('d M Y')
                ->sortable(),
        ])
        ->filters([])
        ->actions([
            \Filament\Tables\Actions\EditAction::make(),
            \Filament\Tables\Actions\DeleteAction::make()
        ->requiresConfirmation()
        ->modalHeading('Hapus Kategori?')
        ->modalDescription('Hati-hati, menghapus kategori ini akan menghapus semua Aset di dalamnya.'),
        ]);
}

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCategories::route('/'),
        ];
    }

    
}
