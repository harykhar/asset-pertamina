<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    public static function canViewAny(): bool
    {
        return auth()->user()->role === 'super_admin';
    }

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 0;

    public static function form(Form $form): Form
{
    return $form->schema([
        \Filament\Forms\Components\TextInput::make('name')->required(),
        \Filament\Forms\Components\TextInput::make('email')->email()->required(),
        \Filament\Forms\Components\Select::make('role')
            ->options([
                'super_admin' => 'Super Admin (Semua Akses)',
                'admin' => 'Admin (Kelola Stok)',
                'user' => 'User (Peminjam)',
            ])
            ->required(),
        \Filament\Forms\Components\TextInput::make('password')
            ->password()
            ->dehydrateStateUsing(fn ($state) => \Hash::make($state))
            ->visible(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
            ->required(),
    ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            \Filament\Tables\Columns\TextColumn::make('name')
                ->label('Nama Lengkap')
                ->searchable()
                ->sortable(),
                
            \Filament\Tables\Columns\TextColumn::make('email')
                ->label('Email')
                ->searchable(),
                
            \Filament\Tables\Columns\TextColumn::make('role')
                ->label('Role')
                ->badge() // Membuat tampilan role jadi lebih menarik (berwarna)
                ->color(fn (string $state): string => match ($state) {
                    'super_admin' => 'success', // Hijau
                    'admin' => 'info',          // Biru
                    'user' => 'warning',        // Kuning/Amber
                    default => 'gray',
                })
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'super_admin' => 'Super Admin',
                    'admin' => 'Admin Gudang',
                    'user' => 'Peminjam Barang',
                    default => $state,
                }),

            \Filament\Tables\Columns\TextColumn::make('created_at')
                ->label('Terdaftar Sejak')
                ->dateTime('d M Y')
                ->sortable(),
        ])
        ->filters([
            //
        ])
        ->actions([
            \Filament\Tables\Actions\EditAction::make(),
            \Filament\Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    
}
