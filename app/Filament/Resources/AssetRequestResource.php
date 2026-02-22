<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AssetRequestResource\Pages;
use App\Models\AssetRequest;
use App\Models\Asset;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class AssetRequestResource extends Resource
{
    protected static ?string $model = AssetRequest::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Permohonan Pinjam';
    protected static ?int $navigationSort = 5;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereIn('status', ['pending', 'approved']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Buat Permohonan Pinjam Baru')
                    ->description('Isi data di bawah ini untuk mengajukan peminjaman aset.')
                    ->schema([
                        Forms\Components\Hidden::make('user_id')
                            ->default(fn () => auth()->id())
                            ->required(),
                        
                        // MODIFIKASI: Menampilkan stok dan mematikan pilihan jika stok 0
                        Forms\Components\Select::make('asset_id')
                            ->label('Barang yang Dipinjam')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->options(function () {
                                return Asset::all()->mapWithKeys(function ($asset) {
                                    $label = $asset->stock > 0 
                                        ? "{$asset->item_name} (Stok: {$asset->stock})" 
                                        : "{$asset->item_name} (STOK HABIS)";
                                    
                                    return [$asset->id => $label];
                                });
                            })
                            ->disableOptionWhen(function (string $value): bool {
                                $asset = Asset::find($value);
                                return $asset ? $asset->stock <= 0 : false;
                            }),

                        Forms\Components\TextInput::make('quantity')
                            ->label('Jumlah')
                            ->numeric()
                            ->default(1)
                            ->required()
                            ->minValue(1),

                        Forms\Components\Textarea::make('reason')
                            ->label('Alasan Peminjaman')
                            ->placeholder('Contoh: Untuk keperluan kantor Sanga Sanga')
                            ->rows(3),
                        
                        Forms\Components\Hidden::make('status')
                            ->default('pending'),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label('Pemohon')->searchable(),
                Tables\Columns\TextColumn::make('asset.item_name')->label('Barang'),
                Tables\Columns\TextColumn::make('quantity')->label('Jumlah'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => $state === 'pending' ? 'Menunggu' : 'Sedang Dipinjam'),
                Tables\Columns\TextColumn::make('created_at')->label('Tgl Request')->dateTime()->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $asset = Asset::find($record->asset_id);

                        if ($asset->stock < $record->quantity) {
                            Notification::make()
                                ->title('Stok Tidak Mencukupi')
                                ->body("Stok {$asset->item_name} sisa {$asset->stock}. Tidak bisa diproses.")
                                ->danger()
                                ->send();
                            return; 
                        }

                        DB::transaction(function () use ($record, $asset) {
                            $record->update(['status' => 'approved']);
                            $asset->decrement('stock', $record->quantity);

                            Transaction::create([
                                'asset_id' => $record->asset_id,
                                'type' => 'out',
                                'quantity' => $record->quantity,
                                'transaction_date' => now(),
                                'recipient_or_sender' => $record->user->name . ' (Peminjaman)',
                            ]);
                        });

                        Notification::make()->title('Peminjaman Disetujui')->success()->send();
                    }),

                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['status' => 'rejected']);
                        Notification::make()->title('Permintaan Ditolak')->warning()->send();
                    }),

                Tables\Actions\Action::make('returnAsset')
                    ->label('Barang Kembali')
                    ->icon('heroicon-o-arrow-path')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === 'approved')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        DB::transaction(function () use ($record) {
                            $record->update(['status' => 'returned']);
                            $asset = Asset::find($record->asset_id);
                            $asset->increment('stock', $record->quantity);

                            Transaction::create([
                                'asset_id' => $record->asset_id,
                                'type' => 'in',
                                'quantity' => $record->quantity,
                                'transaction_date' => now(),
                                'recipient_or_sender' => $record->user->name . ' (Pengembalian)',
                            ]);
                        });
                        Notification::make()->title('Barang Telah Dikembalikan')->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListAssetRequests::route('/')];
    }
}