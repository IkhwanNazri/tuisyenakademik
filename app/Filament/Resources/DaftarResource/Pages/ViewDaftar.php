<?php
namespace App\Filament\Resources\DaftarResource\Pages;

use App\Filament\Resources\DaftarResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;

class ViewDaftar extends ViewRecord
{
    protected static string $resource = DaftarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Boleh tambah back button atau action lain
        ];
    }

    public function infolist(Infolists\Infolist $infolist): Infolists\Infolist
    {
        return $infolist
            ->schema([
                Section::make('Maklumat Pendaftaran')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('year_intake')
                            ->label('Tahun Pengambilan'),
                        TextEntry::make('enrollment_start')
                            ->label('Bulan Mula'),
                        TextEntry::make('kelas')
                            ->label('Kelas'),
                        TextEntry::make('harga_kelas')
                            ->label('Harga Kelas')
                            ->suffix(' RM'),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'approved' => 'success',
                                'rejected' => 'danger',
                                default => 'gray',
                            }),
                    ]),

                Section::make('Maklumat Pelajar')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('student_name')
                            ->label('Nama Pelajar'),
                        TextEntry::make('mykid')
                            ->label('Nombor MyKID'),
                        TextEntry::make('darjah')
                            ->label('Tahun/Darjah'),
                        TextEntry::make('gender')
                            ->label('Jantina'),
                    ]),

                Section::make('Maklumat Penjaga')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('guardian_first_name')
                            ->label('Nama Pertama'),
                        TextEntry::make('guardian_last_name')
                            ->label('Nama Akhir'),
                        TextEntry::make('guardian_email')
                            ->label('Email'),
                        TextEntry::make('guardian_mobile')
                            ->label('Nombor Telefon'),
                        TextEntry::make('guardian_home')
                            ->label('Nomor Rumah')
                            ->columnSpan(2),
                    ]),

                Section::make('Lain-lain')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('how_know')
                            ->label('Bagaimana Anda Tahu Tentang Kami'),
                        TextEntry::make('created_at')
                            ->label('Tarikh Pendaftaran')
                            ->dateTime('d/m/Y H:i'),
                    ]),
            ]);
    }
}