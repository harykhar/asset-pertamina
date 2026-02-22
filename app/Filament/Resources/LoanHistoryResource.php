<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LoanHistoryResource\Pages;
use App\Models\AssetRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LoanHistoryResource extends Resource
{
    protected static ?string $model = AssetRequest::class;
    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationLabel = 'Riwayat Pinjam';
    protected static ?int $navigationSort = 6; 

    public static function canCreate(): bool { return false; }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereIn('status', ['returned', 'rejected']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('updated_at')->label('Tanggal Selesai')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('user.name')->label('Peminjam')->searchable(),
                Tables\Columns\TextColumn::make('asset.item_name')->label('Barang')->searchable(),
                Tables\Columns\TextColumn::make('quantity')->label('Jumlah'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'returned' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'returned' => 'Sudah Kembali',
                        'rejected' => 'Ditolak',
                        default => $state,
                    }),
            ])
            ->defaultSort('updated_at', 'desc')
            ->actions([])
            ->bulkActions([]); // BULK ACTION DIHAPUS
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListLoanHistories::route('/')];
    }
}