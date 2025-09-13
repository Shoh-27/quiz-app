<?php

namespace App\Http\Controllers;

use App\Events\ScoreUpdated;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller {
    public function index() {
        $quizzes = Quiz::all();
        return view('quizzes.index', compact('quizzes'));
    }

    public function create() {
        return view('quizzes.create');
    }

    public function store(Request $request) {
        $quiz = Auth::user()->quizzes()->create($request->only('title', 'description', 'is_multiplayer'));
        // Handle questions input (assume form submits array of questions)
        foreach ($request->questions as $q) {
            $quiz->questions()->create([
                'question_text' => $q['text'],
                'options' => $q['options'],
                'correct_answer' => $q['correct'],
                'time_limit' => $q['time_limit'],
            ]);
        }
        return redirect()->route('quizzes.index');
    }

    public function show(Quiz $quiz) {
        return view('quizzes.show', compact('quiz'));
    }

    public function play(Quiz $quiz) {
        $score = Score::firstOrCreate(['user_id' => Auth::id(), 'quiz_id' => $quiz->id]);
        $questions = $quiz->questions;  // Load questions
        return view('quizzes.play', compact('quiz', 'questions', 'score'));
    }

    public function answer(Request $request, Quiz $quiz) {
        $score = Score::where('user_id', Auth::id())->where('quiz_id', $quiz->id)->first();
        $question = Question::find($request->question_id);
        if ($request->answer === $question->correct_answer) {
            $score->increment('score', 10);  // Add points
        }
        // Broadcast update
        broadcast(new ScoreUpdated($score))->toOthers();
        return response()->json(['success' => true]);
    }
}
