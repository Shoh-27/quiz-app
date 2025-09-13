@extends('layouts.app')

@section('content')
    <h1>{{ $room->quiz->title }} (Xona: {{ $room->room_code }})</h1>
    <div class="row">
        <div class="col-md-8">
            <div id="question" class="card p-3">
                @foreach ($questions as $index => $question)
                    <div class="q {{ $index > 0 ? 'd-none' : '' }}" data-id="{{ $question->id }}" data-time="{{ $question->time_limit }}">
                        <h4>{{ $question->question_text }}</h4>
                        @foreach ($question->options as $key => $option)
                            <button class="btn btn-outline-primary mb-2 answer-btn" data-answer="{{ explode(': ', $option)[0] }}">{{ $option }}</button>
                        @endforeach
                        <div id="timer" class="mt-3">Vaqt: {{ $question->time_limit }} sekund</div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-md-4">
            <h3>Leaderboard</h3>
            <div id="leaderboard" class="list-group">
                @foreach ($room->scores->sortByDesc('score') as $s)
                    <div class="list-group-item">{{ $s->user->name }}: {{ $s->score }}</div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        let currentQuestion = 0;
        const questions = document.querySelectorAll('.q');
        let timer;

        function startTimer(time, questionElement) {
            clearInterval(timer);
            const timerDisplay = questionElement.querySelector('#timer');
            timer = setInterval(() => {
                if (time <= 0) {
                    clearInterval(timer);
                    nextQuestion();
                }
                timerDisplay.textContent = `Vaqt: ${time--} sekund`;
            }, 1000);
        }

        function nextQuestion() {
            questions[currentQuestion].classList.add('d-none');
            currentQuestion++;
            if (currentQuestion < questions.length) {
                questions[currentQuestion].classList.remove('d-none');
                startTimer(questions[currentQuestion].dataset.time, questions[currentQuestion]);
            } else {
                alert('Test tugadi!');
            }
        }

        document.querySelectorAll('.answer-btn').forEach(button => {
            button.addEventListener('click', () => {
                const questionId = button.parentElement.dataset.id;
                const answer = button.dataset.answer;

                axios.post(`/quizzes/{{ $room->quiz->id }}/answer`, {
                    question_id: questionId,
                    answer: answer
                }).then(response => {
                    nextQuestion();
                });
            });
        });

        // Birinchi savol uchun taymer
        startTimer(questions[0].dataset.time, questions[0]);

        // Real-time leaderboard yangilanishi
        Echo.channel(`room.{{ $room->id }}`)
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
