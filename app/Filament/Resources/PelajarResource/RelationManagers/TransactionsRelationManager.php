<?php

namespace App\Filament\Resources\PelajarResource\RelationManagers;

use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class TransactionsRelationManager extends RelationManager
{
    protected static string $relationship = 'transactions';

    protected static ?string $title = 'Rekod Pembayaran';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('bill_code')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('bill_code')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Tarikh')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Jenis')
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
                    ->prefix('RM ')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'success', '1' => 'success',
                        'pending', '2' => 'warning',
                        'failed', '3' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'success', '1' => 'Berjaya',
                        'pending', '2' => 'Belum Bayar',
                        'failed', '3' => 'Gagal',
                        default => ucfirst($state),
                    }),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\Action::make('download_receipt')
                    ->label('Resit')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->visible(fn (Transaction $record) => $record->status == 'success' || $record->status == '1')
                    ->url(fn (Transaction $record) => route('transaction.pdf', $record->id))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
