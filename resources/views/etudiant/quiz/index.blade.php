@extends('adminlte::page')

@section('title', 'Quiz')

@section('content_header')
    <h1>Quiz : {{ $quiz->titre }}</h1>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($tentative && $tentative->statut === 'termine')
        <div class="card">
            <div class="card-body text-center">
                <h3>Vous avez deja passe ce quiz.</h3>
                <h2 class="{{ $tentative->note_finale >= $quiz->note_minimum ? 'text-success' : 'text-danger' }}">
                    Votre note : {{ $tentative->note_finale }} / {{ $quiz->note_totale ?? 20 }}
                </h2>
                <p class="mb-0">
                    Note minimum : {{ $quiz->note_minimum }} / {{ $quiz->note_totale ?? 20 }}
                </p>
                <a href="{{ route('etudiant.formations.index') }}" class="btn btn-primary mt-3">
                    Retour aux formations
                </a>
            </div>
        </div>

    @elseif(! $tentative)
        <div class="card">
            <div class="card-body text-center">
                <h4>{{ $quiz->nombre_questions }} questions</h4>
                <p>
                    Note totale : {{ $quiz->note_totale ?? 20 }} |
                    Note minimum : {{ $quiz->note_minimum }} |
                    Duree : {{ $quiz->duree }} min
                </p>
                <form action="{{ route('etudiant.quiz.commencer', [$formation_id, $quiz->id]) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        Commencer la tentative
                    </button>
                </form>
            </div>
        </div>

    @else
        {{-- Timer --}}
        <div class="card mb-3" id="timer-card">
            <div class="card-body text-center">
                <h4>Temps restant : <span id="timer" class="text-danger font-weight-bold"></span></h4>
                <div class="progress">
                    <div id="progress-bar" class="progress-bar bg-success" style="width: 100%"></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form id="quiz-form" action="{{ route('etudiant.quiz.soumettre', [$formation_id, $quiz->id]) }}" method="POST">
                    @csrf

                    @foreach($questions as $i => $question)
                        <div class="card mb-3">
                            <div class="card-body">
                                <p>
                                    <strong>{{ $i + 1 }}. {{ $question->question }}</strong>
                                    <span class="badge badge-info">{{ $question->note }} point(s)</span>
                                </p>

                                @foreach($question->reponses as $reponse)
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="reponses[{{ $question->id }}][]"
                                               value="{{ $reponse->id }}"
                                               id="reponse_{{ $reponse->id }}">
                                        <label class="form-check-label" for="reponse_{{ $reponse->id }}">
                                            {{ $reponse->texte }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <button type="submit" class="btn btn-success">
                        Soumettre le quiz
                    </button>
                </form>
            </div>
        </div>
    @endif
@endsection

@section('js')
@if($tentative && $tentative->statut !== 'termine')
<script>
    // Duree en secondes
    var dureeMinutes = {{ $quiz->duree }};
    var totalSecondes = dureeMinutes * 60;
    var secondesRestantes = totalSecondes;

    function updateTimer() {
        var minutes = Math.floor(secondesRestantes / 60);
        var secondes = secondesRestantes % 60;

        // Afficher le timer
        document.getElementById('timer').textContent =
            (minutes < 10 ? '0' : '') + minutes + ':' +
            (secondes < 10 ? '0' : '') + secondes;

        // Mettre a jour la barre de progression
        var pourcentage = (secondesRestantes / totalSecondes) * 100;
        var progressBar = document.getElementById('progress-bar');
        progressBar.style.width = pourcentage + '%';

        // Changer couleur selon le temps restant
        if (pourcentage > 50) {
            progressBar.className = 'progress-bar bg-success';
        } else if (pourcentage > 25) {
            progressBar.className = 'progress-bar bg-warning';
        } else {
            progressBar.className = 'progress-bar bg-danger';
        }

        // Changer couleur du timer
        if (secondesRestantes <= 60) {
            document.getElementById('timer').className = 'text-danger font-weight-bold';
        } else if (secondesRestantes <= 180) {
            document.getElementById('timer').className = 'text-warning font-weight-bold';
        }

        if (secondesRestantes <= 0) {
            // Temps ecoule — soumettre automatiquement
            clearInterval(interval);
            alert('Temps ecoule ! Le quiz va etre soumis automatiquement.');
            document.getElementById('quiz-form').submit();
        }

        secondesRestantes--;
    }

    // Lancer le timer immediatement
    updateTimer();
    var interval = setInterval(updateTimer, 1000);

    // Soumettre manuellement aussi arrete le timer
    document.getElementById('quiz-form').addEventListener('submit', function() {
        clearInterval(interval);
    });
</script>
@endif
@endsection