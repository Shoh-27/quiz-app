@extends('layouts.app')

@section('content')
    <h1>{{ $quiz->title }}</h1>
    <p>{{ $quiz->description }}</p>
    <h3>Savollar</h3>
    <ul class="list-group">
        @foreach ($quiz->questions as $question)
            <li class="list-group-item">
                <strong>{{ $question->question_text }}</strong>
                <ul>
                    @foreach ($question->options as $option)
                        <li>{{ $option }} {{ $question->correct_answer == explode(': ', $option)[0] ? '(To‘g‘ri)' : '' }}</li>
                    @endforeach
                </ul>
                <p>Vaqt cheklovi: {{ $question->time_limit }} sekund</p>
            </li>
        @endforeach
    </ul>
    <a href="{{ route('quizzes.play', $quiz) }}" class="btn btn-success mt-3">O‘ynash</a>
    @if ($quiz->is_multiplayer)
        <form action="{{ route('rooms.store') }}" method="POST" class="d-inline">
            @csrf
            <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
            <button type="submit" class="btn btn-primary mt-3">Multiplayer Xona Yaratish</button>
        </form>
    @endif
@endsection
