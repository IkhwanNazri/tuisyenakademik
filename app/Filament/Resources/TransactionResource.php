<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    
    protected static ?string $navigationLabel = 'Transaksi Bayaran';
    
    protected static ?string $pluralModelLabel = 'Transaksi Bayaran';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),
                Forms\Components\Select::make('daftar_id')
                    ->relationship('daftar', 'student_name')
                    ->label('Nama Pelajar')
                    ->searchable(),
                Forms\Components\TextInput::make('type')
                    ->label('Jenis Bayaran'),
                Forms\Components\TextInput::make('bulan')
                    ->label('Bulan'),
                Forms\Components\TextInput::make('jumlah')
                    ->label('Jumlah (RM)')
                    ->numeric(),
                Forms\Components\TextInput::make('bill_code')
                    ->label('Bill Code'),
                Forms\Components\Select::make('status')
                    ->options([
                        '1' => 'Success',
                        '2' => 'Pending',
                        '3' => 'Failed',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('updated_at')
                    ->label('Masa Bayaran')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->description(fn (Transaction $record): string => $record->created_at->diffForHumans()),
                TextColumn::make('user.name')
                    ->label('Maklumat Pembayar')
                    ->searchable()
                    ->description(fn (Transaction $record): string => $record->user?->email ?? 'Tiada Email'),
                TextColumn::make('daftar.student_name')
                    ->label('Nama Pelajar / Kelas')
                    ->searchable()
                    ->description(fn (Transaction $record): string => ($record->kelas ?? 'Tiada Kelas')),
                TextColumn::make('type')
                    ->label('Jenis Item')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'registration' => 'Pendaftaran',
                        'monthly' => 'Yuran Bulanan',
                        'module' => 'Buku / Modul',
                        default => ucfirst($state),
                    }),
                TextColumn::make('bulan')
                    ->label('Bulan'),
                TextColumn::make('harga_kelas')
                    ->label('Amaun (RM)')
                    ->money('MYR')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'success' => 'success',
                        '1' => 'success',
                        'pending' => 'warning',
                        '2' => 'warning',
                        'failed' => 'danger',
                        '3' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'success', '1' => 'Berjaya',
                        'pending', '2' => 'Belum Bayar',
                        'failed', '3' => 'Gagal',
                        default => ucfirst($state),
                    }),
                TextColumn::make('bill_code')
                    ->label('No. Invois')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        '1' => 'Success',
                        '2' => 'Pending',
                        '3' => 'Failed',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
