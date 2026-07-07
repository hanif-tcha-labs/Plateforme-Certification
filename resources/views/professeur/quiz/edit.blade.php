@extends('adminlte::page')

@section('title', 'Modifier le Quiz')

@section('content_header')
    <h1>Modifier : {{ $quiz->titre }}</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('professeur.quiz.update', [$formation_id, $quiz->id]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="titre">Titre du quiz</label>
                    <input type="text" class="form-control @error('titre') is-invalid @enderror" id="titre" name="titre" value="{{ old('titre', $quiz->titre) }}" required>
                    @error('titre')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nombre_questions">Nombre de questions par tentative</label>
                    <input type="number" class="form-control @error('nombre_questions') is-invalid @enderror" id="nombre_questions" name="nombre_questions" value="{{ old('nombre_questions', $quiz->nombre_questions) }}" required>
                    @error('nombre_questions')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="note_totale">Note totale</label>
                    <input type="number" class="form-control @error('note_totale') is-invalid @enderror" id="note_totale" name="note_totale" value="{{ old('note_totale', $quiz->note_totale ?? 20) }}" required>
                    @error('note_totale')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="note_minimum">Note minimum pour valider</label>
                    <input type="number" class="form-control @error('note_minimum') is-invalid @enderror" id="note_minimum" name="note_minimum" value="{{ old('note_minimum', $quiz->note_minimum) }}" required>
                    @error('note_minimum')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="duree">Durée (en minutes)</label>
                    <input type="number" class="form-control @error('duree') is-invalid @enderror" id="duree" name="duree" value="{{ old('duree', $quiz->duree) }}" required>
                    @error('duree')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-warning">Modifier le quiz</button>
                    <a href="{{ route('professeur.quiz.index', $formation_id) }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection