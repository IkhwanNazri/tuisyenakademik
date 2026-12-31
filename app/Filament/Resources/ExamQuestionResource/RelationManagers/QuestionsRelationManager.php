<?php

namespace App\Filament\Resources\ExamQuestionResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
               Forms\Components\Grid::make(2)
                ->schema([
                    Forms\Components\Section::make('Detail Soal')
                        ->schema([
                            Forms\Components\RichEditor::make('pertanyaan')->required(),
                            Forms\Components\TextInput::make('urutan')->numeric()->default(1),
                            Forms\Components\TextInput::make('poin')->numeric()->default(5),
                        ])->columnSpan(1),

                    Forms\Components\Section::make('Pilihan Jawaban')
                        ->schema([
                            Forms\Components\Repeater::make('pilihan_jawaban')
                                ->schema([
                                    Forms\Components\TextInput::make('teks_jawaban')
                                        ->label('Teks Jawaban')
                                        ->required(),
                                    Forms\Components\Toggle::make('is_benar')
                                        ->label('Jawaban Benar')
                                        // Pastikan hanya satu pilihan yang boleh 'Benar'
                                        ->live(), 
                                ])
                                ->addActionLabel('Tambah Pilihan')
                                ->reorderable(true)
                                ->collapsible(),
                        ])->columnSpan(1),
                ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('pertanyaan')
            ->columns([
                Tables\Columns\TextColumn::make('pertanyaan'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
