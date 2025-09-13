@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-3">{{ $quiz->title }}</h1>
        <p class="text-muted">{{ $quiz->description }}</p>

        <h3 class="mt-4">Savollar</h3>
        <ul class="list-group">
            @foreach ($quiz->questions as $question)
                <li class="list-group-item">
                    <div class="mb-2">
                        <strong>{{ $loop->iteration }}. {{ $question->question_text }}</strong>
                    </div>

                    <ul class="list-unstyled ms-3">
                        @foreach (json_decode($question->options, true) ?? [] as $option)
                            <li>
                                {{ $option }}
                                @if ($question->correct_answer === $option)
                                    <span class="badge bg-success">To‘g‘ri javob</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>

                    @if ($question->time_limit)
                        <p class="text-muted mt-2">
                            <small>⏳ Vaqt cheklovi: {{ $question->time_limit }} sekund</small>
                        </p>
                    @endif
                </li>
            @endforeach
        </ul>

        <div class="mt-4">
            <a href="{{ route('quizzes.play', $quiz) }}" class="btn btn-success">
                O‘ynash
            </a>

            @if ($quiz->is_multiplayer)
                <form action="{{ route('rooms.store') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                    <button type="submit" class="btn btn-primary">
                        Multiplayer Xona Yaratish
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
