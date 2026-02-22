<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AssetRequestResource\Pages;
use App\Models\AssetRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class AssetRequestResource extends Resource
{
    protected static ?string $model = AssetRequest::class;
    protected static ?string $navigationLabel = 'Peminjaman Aset';
    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();
        $query = parent::getEloquentQuery();
        
        $query->whereIn('status', ['pending', 'approved']);

        // Filter: Sembunyikan barang yang kategorinya Izin Pinjam-nya OFF
        $query->whereHas('asset.category', function ($q) {
            $q->where('can_be_loaned', true);
        });

        if (!in_array($user->role, ['super_admin', 'admin'])) {
            $query->where('user_id', $user->id);
        }
        
        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Form Pengajuan Pinjam')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->label('Nama Peminjam')
                            ->default(Auth::id())
                            ->disabled(fn () => !in_array(Auth::user()->role, ['super_admin', 'admin']))
                            ->dehydrated()
                            ->required(),

                        Forms\Components\Select::make('asset_id')
                            ->relationship('asset', 'item_name', function (Builder $query) {
                                return $query->whereHas('category', function ($q) {
                                    $q->where('can_be_loaned', true);
                                });
                            })
                            ->label('Pilih Barang')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\TextInput::make('quantity')
                            ->label('Jumlah')
                            ->numeric()
                            ->default(1)
                            ->required(),

                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Menunggu',
                                'approved' => 'Dipinjam',
                                'rejected' => 'Ditolak',
                                'returned' => 'Kembali',
                            ])
                            ->default('pending')
                            ->label('Status')
                            ->disabled(fn () => !in_array(Auth::user()->role, ['super_admin', 'admin']))
                            ->dehydrated(),

                        Forms\Components\Textarea::make('reason')
                            ->label('Alasan')
                            ->columnSpanFull(),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label('Peminjam'),
                Tables\Columns\TextColumn::make('asset.item_name')->label('Barang'),
                Tables\Columns\TextColumn::make('quantity')->label('Qty'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Menunggu',
                        'approved' => 'Dipinjam',
                    }),
            ])
            ->actions([
                Action::make('setujui')
                    ->label('Setujui')
                    ->icon('heroicon-m-check-circle')
                    ->color('success')
                    ->hidden(fn (AssetRequest $record) => $record->status !== 'pending')
                    ->visible(fn () => in_array(Auth::user()->role, ['super_admin', 'admin']))
                    ->action(fn (AssetRequest $record) => $record->update(['status' => 'approved'])),

                Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-m-x-circle')
                    ->color('danger')
                    ->hidden(fn (AssetRequest $record) => $record->status !== 'pending')
                    ->visible(fn () => in_array(Auth::user()->role, ['super_admin', 'admin']))
                    ->action(fn (AssetRequest $record) => $record->update(['status' => 'rejected'])),

                Action::make('kembalikan')
                    ->label('Barang Kembali')
                    ->icon('heroicon-m-arrow-path')
                    ->color('info')
                    ->hidden(fn (AssetRequest $record) => $record->status !== 'approved')
                    ->visible(fn () => in_array(Auth::user()->role, ['super_admin', 'admin']))
                    ->action(fn (AssetRequest $record) => $record->update(['status' => 'returned'])),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAssetRequests::route('/'),
            'create' => Pages\CreateAssetRequest::route('/create'),
        ];
    }
}