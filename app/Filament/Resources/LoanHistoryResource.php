<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LoanHistoryResource\Pages;
use App\Models\AssetRequest;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class LoanHistoryResource extends Resource
{
    protected static ?string $model = AssetRequest::class;
    
    public static function canCreate(): bool
    {
        return false;
    }

    protected static ?string $navigationLabel = 'Riwayat Pinjam';
    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();
        $query = parent::getEloquentQuery();

        $query->whereIn('status', ['rejected', 'returned']);

        if (!in_array($user->role, ['super_admin', 'admin'])) {
            $query->where('user_id', $user->id);
        }
        
        return $query;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label('Nama Peminjam')->searchable(),
                Tables\Columns\TextColumn::make('asset.item_name')->label('Nama Barang')->searchable(),
                Tables\Columns\TextColumn::make('quantity')->label('Jumlah')->alignCenter(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status Terakhir')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'rejected' => 'danger',
                        'returned' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'rejected' => 'Permintaan Ditolak',
                        'returned' => 'Sudah Dikembalikan',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('updated_at')->label('Tanggal Selesai')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Pilah Berdasarkan')
                    ->options([
                        'rejected' => 'Barang Ditolak',
                        'returned' => 'Barang Kembali',
                    ])
                    ->placeholder('Semua Riwayat'),
            ])
            ->actions([])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLoanHistories::route('/'),
        ];
    }
}