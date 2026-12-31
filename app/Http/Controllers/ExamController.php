<?php

namespace App\Http\Controllers;

use App\Models\ExamQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    public function index()
    {
        // Get active exams
        $exams = ExamQuestion::where('is_aktif', true)->get();
        
        return view('user.exams', compact('exams'));
    }

    public function show(ExamQuestion $exam)
    {
        // Check if user has access or if exam is active
        if (!$exam->is_aktif) {
            abort(404);
        }

        $questions = $exam->questions()->orderBy('urutan')->get();
        
        return view('user.exams-show', compact('exam', 'questions'));
    }
}
