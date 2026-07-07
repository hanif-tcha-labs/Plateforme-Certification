@extends('adminlte::page')

@section('title', 'Nouvelle Question')

@section('content_header')
    <h1>Nouvelle question - {{ $formation->titre }}</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('professeur.questions.store', $formation_id) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Question</label>
                    <textarea name="question" class="form-control" rows="3" required>{{ old('question') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Note de la question</label>
                    <input type="number" name="note" class="form-control" value="{{ old('note', 1) }}" min="0.01" step="0.01" required>
                </div>

                <div id="choix-container">
                    @foreach(['a', 'b'] as $lettre)
                        <div class="form-group choix-item" data-lettre="{{ $lettre }}">
                            <label>Reponse {{ strtoupper($lettre) }}</label>
                            <input type="text" name="choix[{{ $lettre }}]" class="form-control mb-2" value="{{ old('choix.'.$lettre) }}" required>

                            <div class="form-check mb-2">
                                <input type="checkbox" name="reponses_correctes[]" value="{{ $lettre }}" class="form-check-input correct-toggle" id="correct_{{ $lettre }}" {{ in_array($lettre, old('reponses_correctes', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="correct_{{ $lettre }}">Reponse correcte</label>
                            </div>

                            <div class="form-group note-accordee">
                                <label>Note accordee</label>
                                <input type="number" name="notes_accordees[{{ $lettre }}]" class="form-control" value="{{ old('notes_accordees.'.$lettre, 0) }}" min="0" step="0.01">
                            </div>

                            <div class="form-group note-retranchee">
                                <label>Note retranchee</label>
                                <input type="number" name="notes_retranchees[{{ $lettre }}]" class="form-control" value="{{ old('notes_retranchees.'.$lettre, 0) }}" min="0" step="0.01">
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-secondary mb-3" id="ajouter-choix">+ Ajouter une reponse</button>

                <button type="submit" class="btn btn-primary">Creer</button>
                <a href="{{ route('professeur.questions.index', $formation_id) }}" class="btn btn-secondary ml-2">Annuler</a>
            </form>
        </div>
    </div>
@endsection

@section('js')
<script>
    const lettres = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h'];
    let compteur = 2;

    function syncChoiceFields(item) {
        const toggle = item.querySelector('.correct-toggle');
        item.querySelector('.note-accordee').style.display = toggle.checked ? 'block' : 'none';
        item.querySelector('.note-retranchee').style.display = toggle.checked ? 'none' : 'block';
    }

    document.querySelectorAll('.choix-item').forEach(syncChoiceFields);

    document.getElementById('choix-container').addEventListener('change', function(e) {
        if (e.target.classList.contains('correct-toggle')) {
            syncChoiceFields(e.target.closest('.choix-item'));
        }
    });

    document.getElementById('ajouter-choix').addEventListener('click', function() {
        if (compteur >= lettres.length) {
            alert('Maximum 8 reponses !');
            return;
        }

        const lettre = lettres[compteur++];
        const div = document.createElement('div');
        div.classList.add('form-group', 'choix-item');
        div.dataset.lettre = lettre;
        div.innerHTML = `
            <label>Reponse ${lettre.toUpperCase()}</label>
            <input type="text" name="choix[${lettre}]" class="form-control mb-2" required>

            <div class="form-check mb-2">
                <input type="checkbox" name="reponses_correctes[]" value="${lettre}" class="form-check-input correct-toggle" id="correct_${lettre}">
                <label class="form-check-label" for="correct_${lettre}">Reponse correcte</label>
            </div>

            <div class="form-group note-accordee">
                <label>Note accordee</label>
                <input type="number" name="notes_accordees[${lettre}]" class="form-control" value="0" min="0" step="0.01">
            </div>

            <div class="form-group note-retranchee">
                <label>Note retranchee</label>
                <input type="number" name="notes_retranchees[${lettre}]" class="form-control" value="0" min="0" step="0.01">
            </div>

            <button type="button" class="btn btn-danger supprimer-choix">Supprimer</button>
        `;
        document.getElementById('choix-container').appendChild(div);
        syncChoiceFields(div);
    });

    document.getElementById('choix-container').addEventListener('click', function(e) {
        if (e.target.classList.contains('supprimer-choix')) {
            e.target.closest('.choix-item').remove();
        }
    });
</script>
@endsection