<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationGroup = 'OFFICE';
    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Riwayat Transaksi';

    /**
     * Membatasi akses: Hanya Super Admin dan Admin yang bisa melihat menu ini.
     */
    public static function canViewAny(): bool
    {
        return in_array(auth()->user()->role, ['super_admin', 'admin']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Transaksi')
                    ->schema([
                        Forms\Components\Select::make('asset_id')
                            ->relationship('asset', 'item_name')
                            ->required()
                            ->label('Nama Barang'),
                        Forms\Components\Select::make('type')
                            ->options([
                                'in' => 'Barang Masuk',
                                'out' => 'Barang Keluar',
                            ])
                            ->required()
                            ->label('Tipe Transaksi'),
                        Forms\Components\TextInput::make('quantity')
                            ->numeric()
                            ->required()
                            ->label('Jumlah'),
                        Forms\Components\DatePicker::make('transaction_date')
                            ->default(now())
                            ->required()
                            ->label('Tanggal Transaksi'),
                        Forms\Components\TextInput::make('recipient_or_sender')
                            ->required()
                            ->label('Pihak Terkait (Penerima/Pengirim)'),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('asset.item_name')
                    ->label('Barang')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'in' => 'success',
                        'out' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => $state === 'in' ? 'Masuk' : 'Keluar'),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Jumlah')
                    ->sortable(),
                Tables\Columns\TextColumn::make('recipient_or_sender')
                    ->label('Pihak Terkait')
                    ->searchable(),
                Tables\Columns\TextColumn::make('transaction_date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    // FITUR EXCEL UNTUK LAPORAN PERTAMINA
                    ExportBulkAction::make()
                        ->label('Download Laporan Excel'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }
}