@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>{{ $quiz->title }}</h1>
        <div class="row">
            <div class="col-md-8">
                <div id="question" class="card p-3">
                    @foreach ($questions as $index => $question)
                        <div class="q {{ $index > 0 ? 'd-none' : '' }}"
                             data-id="{{ $question->id }}"
                             data-time="{{ $question->time_limit }}">
                            <h4>{{ $loop->iteration }}. {{ $question->question_text }}</h4>
                            @foreach (json_decode($question->options, true) ?? [] as $option)
                                <button class="btn btn-outline-primary mb-2 answer-btn"
                                        data-answer="{{ $option }}">
                                    {{ $option }}
                                </button>
                            @endforeach
                            <div class="timer mt-3">⏳ Vaqt: {{ $question->time_limit }} sekund</div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-md-4">
                <h3>Leaderboard</h3>
                <div id="leaderboard" class="list-group">
                    @foreach ($quiz->scores->sortByDesc('score') as $s)
                        <div class="list-group-item">
                            {{ $s->user->name }}: {{ $s->score }}
                        </div>
                    @endforeach
                </div>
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
            const timerDisplay = questionElement.querySelector('.timer');
            timer = setInterval(() => {
                timerDisplay.textContent = `⏳ Vaqt: ${time} sekund`;
                if (time-- <= 0) {
                    clearInterval(timer);
                    nextQuestion();
                }
            }, 1000);
        }

        function nextQuestion() {
            questions[currentQuestion].classList.add('d-none');
            currentQuestion++;
            if (currentQuestion < questions.length) {
                questions[currentQuestion].classList.remove('d-none');
                startTimer(questions[currentQuestion].dataset.time, questions[currentQuestion]);
            } else {
                alert('✅ Test tugadi!');
            }
        }

        // Javob yuborish
        document.querySelectorAll('.answer-btn').forEach(button => {
            button.addEventListener('click', () => {
                const questionId = button.closest('.q').dataset.id;
                const answer = button.dataset.answer;

                axios.post(`/quizzes/{{ $quiz->id }}/answer`, {
                    question_id: questionId,
                    answer: answer
                }).then(() => {
                    nextQuestion();
                });
            });
        });

        // Birinchi savol uchun timer
        startTimer(questions[0].dataset.time, questions[0]);

        // Real-time leaderboard
        Echo.channel(`quiz.{{ $quiz->id }}`)
            .listen('ScoreUpdated', (e) => {
                const leaderboard = document.getElementById('leaderboard');
                leaderboard.innerHTML = '';

                // event orqali kelgan score va user’ni yangilash
                leaderboard.innerHTML += `
                    <div class="list-group-item">
                        ${e.user.name}: ${e.score}
                    </div>
                `;
            });
    </script>
@endsection
