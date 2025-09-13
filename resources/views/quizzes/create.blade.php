@extends('layouts.app')

@section('content')
    <h1>Yangi Test Yaratish</h1>
    <form method="POST" action="{{ route('quizzes.store') }}" class="card p-4">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Test Nomi</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Tavsif</label>
            <textarea name="description" id="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label><input type="checkbox" name="is_multiplayer"> Multiplayer Test</label>
        </div>
        <div id="questions">
            <div class="question card p-3 mb-3">
                <div class="mb-3">
                    <label class="form-label">Savol</label>
                    <input type="text" name="questions[0][text]" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Variantlar (JSON formatida, masalan: ["A: Mushuk", "B: It"])</label>
                    <input type="text" name="questions[0][options]" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">To‘g‘ri Javob (masalan: A)</label>
                    <input type="text" name="questions[0][correct]" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Vaqt Cheklovi (sekundda)</label>
                    <input type="number" name="questions[0][time_limit]" value="30" class="form-control" required>
                </div>
            </div>
        </div>
        <button type="button" onclick="addQuestion()" class="btn btn-secondary mb-3">Yana Savol Qo‘shish</button>
        <button type="submit" class="btn btn-primary">Yaratish</button>
    </form>
@endsection

@section('scripts')
    <script>
        let questionCount = 1;
        function addQuestion() {
            const questionsDiv = document.getElementById('questions');
            const newQuestion = document.createElement('div');
            newQuestion.classList.add('question', 'card', 'p-3', 'mb-3');
            newQuestion.innerHTML = `
                <div class="mb-3">
                    <label class="form-label">Savol</label>
                    <input type="text" name="questions[${questionCount}][text]" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Variantlar (JSON formatida)</label>
                    <input type="text" name="questions[${questionCount}][options]" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">To‘g‘ri Javob</label>
                    <input type="text" name="questions[${questionCount}][correct]" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Vaqt Cheklovi (sekundda)</label>
                    <input type="number" name="questions[${questionCount}][time_limit]" value="30" class="form-control" required>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="btn btn-danger btn-sm">O‘chirish</button>
            `;
            questionsDiv.appendChild(newQuestion);
            questionCount++;
        }
    </script>
@endsection
