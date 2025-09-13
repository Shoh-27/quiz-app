@extends('layouts.app')

@section('content')
    <h1>Testlar</h1>
    <a href="{{ route('quizzes.create') }}" class="btn btn-primary mb-3">Yangi Test Yaratish</a>
    <div class="list-group">
        @forelse ($quizzes as $quiz)
            <div class="list-group-item">
                <h5>{{ $quiz->title }}</h5>
                <p>{{ $quiz->description }}</p>
                <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-info btn-sm">Ko‘rish</a>
                <a href="{{ route('quizzes.play', $quiz) }}" class="btn btn-success btn-sm">O‘ynash</a>
                @if ($quiz->is_multiplayer)
                    <form action="{{ route('rooms.store') }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                        <button type="submit" class="btn btn-primary btn-sm">Multiplayer Xona Yaratish</button>
                    </form>
                @endif
            </div>
        @empty
            <p>Hozircha testlar yo‘q.</p>
        @endforelse
    </div>
@endsection
