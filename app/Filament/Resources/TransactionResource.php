<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use Illuminate\Database\Eloquent\Builder;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationGroup = 'OFFICE';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Riwayat Transaksi';

    public static function canViewAny(): bool
    {
        return in_array(auth()->user()->role, ['super_admin', 'admin']);
    }

    public static function form(Forms\Form $form): Forms\Form
{
    return $form
        ->schema([
            Forms\Components\Section::make('Input Transaksi Barang')
                ->schema([
                    Forms\Components\Select::make('asset_id')
                        ->relationship('asset', 'item_name')
                        ->label('Pilih Barang')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Forms\Components\Select::make('type')
                        ->label('Tipe Transaksi')
                        ->options([
                            'in' => 'Barang Masuk',
                            'out' => 'Barang Keluar',
                        ])
                        ->required(),
                    Forms\Components\TextInput::make('quantity')
                        ->label('Jumlah')
                        ->numeric()
                        ->required()
                        ->minValue(1),
                    Forms\Components\DatePicker::make('transaction_date')
                        ->label('Tanggal Transaksi')
                        ->default(now())
                        ->required(),
                    Forms\Components\TextInput::make('recipient_or_sender')
                        ->label('Penerima / Pengirim')
                        ->placeholder('Contoh: Gudang Pusat / Nama Karyawan'),
                ])->columns(2)
        ]);
}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('asset.item_name')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe Transaksi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'in' => 'success',  // Hijau
                        'out' => 'danger',  // Merah
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'in' => 'Barang Masuk',
                        'out' => 'Barang Keluar',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('quantity')
                    ->label('Jumlah')
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make('transaction_date')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                // 1. FILTER TIPE (MASUK/KELUAR)
                SelectFilter::make('type')
                    ->label('Pilah Tipe')
                    ->options([
                        'in' => 'Barang Masuk',
                        'out' => 'Barang Keluar',
                    ])
                    ->placeholder('Semua Transaksi'),

                // 2. FILTER TANGGAL (DARI - SAMPAI)
                Filter::make('transaction_date')
                    ->form([
                        DatePicker::make('dari_tanggal')->label('Dari Tanggal'),
                        DatePicker::make('sampai_tanggal')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('transaction_date', '>=', $date),
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('transaction_date', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['dari_tanggal'] ?? null) {
                            $indicators[] = 'Mulai: ' . \Carbon\Carbon::parse($data['dari_tanggal'])->format('d M Y');
                        }
                        if ($data['sampai_tanggal'] ?? null) {
                            $indicators[] = 'Sampai: ' . \Carbon\Carbon::parse($data['sampai_tanggal'])->format('d M Y');
                        }
                        return $indicators;
                    }),
            ])
            ->headerActions([
                ExportAction::make()->label('Download Excel')->color('success')
            ])
            ->actions([])
            ->bulkActions([]);
    }

    public static function getPages(): array
{
    return [
        'index' => Pages\ListTransactions::route('/'),
        'create' => Pages\CreateTransaction::route('/create'), // Tambahkan baris ini
    ];
}
}