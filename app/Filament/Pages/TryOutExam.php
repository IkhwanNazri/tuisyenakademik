<?php

namespace App\Filament\Pages;

use App\Models\Question;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class TryOutExam extends Page
{
    protected static string $view = 'filament.pages.try-out-exam';
      protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
        protected static ?string $navigationLabel = 'Soalan';
            protected static ?string $title = 'Soalan';
             protected static ?string $navigationGroup = 'Ujian';

                public $questions;
                    public $currentStep = 0;
                        public $answers = [];

                            public function mount()
                                {
                                        $this->questions = Question::all();
                                                
                                                        if ($this->questions->isEmpty()) {
                                                                    return;
                                                                            }

                                                                                    foreach($this->questions as $q) {
                                                                                                $this->answers[$q->id] = null;
                                                                                                        }
                                                                                                            }

                                                                                                                public function nextQuestion()
                                                                                                                    {
                                                                                                                            if ($this->currentStep < count($this->questions) - 1) {
                                                                                                                                        $this->currentStep++;
                                                                                                                                                }
                                                                                                                                                    }

                                                                                                                                                        public function previousQuestion()
                                                                                                                                                            {
                                                                                                                                                                    if ($this->currentStep > 0) {
                                                                                                                                                                                $this->currentStep--;
                                                                                                                                                                                        }
                                                                                                                                                                                            }

                                                                                                                                                                                                public function goToQuestion($index)
                                                                                                                                                                                                    {
                                                                                                                                                                                                            $this->currentStep = $index;
                                                                                                                                                                                                                }

                                                                                                                                                                                                                    public function submitExam()
                                                                                                                                                                                                                        {
                                                                                                                                                                                                                                $totalQuestions = count($this->questions);
                                                                                                                                                                                                                                        $answeredCount = collect($this->answers)->filter()->count();

                                                                                                                                                                                                                                                Notification::make()
                                                                                                                                                                                                                                                            ->title('Tahniah!')
                                                                                                                                                                                                                                                                        ->body("Anda telah menjawab $answeredCount daripada $totalQuestions soalan.")
                                                                                                                                                                                                                                                                                    ->success()
                                                                                                                                                                                                                                                                                                ->send();
                                                                                                                                                                                                                                                                                                            
                                                                                                                                                                                                                                                                                                                    // Sini kau boleh tambah logic simpan ke database Score
                                                                                                                                                                                                                                                                                                                        }
                                                                                                                                                                                                                                                                                                                        }