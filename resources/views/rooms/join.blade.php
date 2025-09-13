@extends('layouts.app')

@section('content')
    <h1>Xona: {{ $room->room_code }}</h1>
    <p>Test: {{ $room->quiz->title }}</p>
    @if ($room->status === 'waiting')
        <p>Xona boshlanishini kuting...</p>
        @if (Auth::id() === $room->quiz->user_id)
            <form action="{{ route('rooms.start', $room->room_code) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">Xonani Boshlash</button>
            </form>
        @endif
    @else
        <a href="{{ route('rooms.play', $room->room_code) }}" class="btn btn-success">O‘ynash</a>
    @endif
    <h3>Aktiv Ishtirokchilar</h3>
    <div id="leaderboard" class="list-group">
        @foreach ($room->scores as $score)
            <div class="list-group-item">{{ $score->user->name }}: {{ $score->score }}</div>
        @endforeach
    </div>
@endsection

@section('scripts')
    <script>
        Echo.channel(`room.{{ $room->id }}`)
            .listen('RoomStarted', (e) => {
                window.location.href = "{{ route('rooms.play', $room->room_code) }}";
            })
            .listen('ScoreUpdated', (e) => {
                const leaderboard = document.getElementById('leaderboard');
                leaderboard.innerHTML = '';
                axios.get(`/rooms/{{ $room->room_code }}/join`).then(response => {
                    response.data.scores.forEach(score => {
                        leaderboard.innerHTML += `<div class="list-group-item">${score.user.name}: ${score.score}</div>`;
                    });
                });
            });
    </script>
@endsection
