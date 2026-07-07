@extends('adminlte::page')

@section('title', 'Créer un Quiz')

@section('content_header')
    <h1>Créer un nouveau quiz</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('professeur.quiz.store', $formation_id) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="titre">Titre du quiz</label>
                    <input type="text" class="form-control @error('titre') is-invalid @enderror" id="titre" name="titre" value="{{ old('titre') }}" required>
                    @error('titre')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nombre_questions">Nombre de questions par tentative</label>
                    <input type="number" class="form-control @error('nombre_questions') is-invalid @enderror" id="nombre_questions" name="nombre_questions" value="{{ old('nombre_questions') }}" required>
                    @error('nombre_questions')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="note_totale">Note totale</label>
                    <input type="number" class="form-control @error('note_totale') is-invalid @enderror" id="note_totale" name="note_totale" value="{{ old('note_totale', 20) }}" required>
                    @error('note_totale')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="note_minimum">Note minimum pour valider</label>
                    <input type="number" class="form-control @error('note_minimum') is-invalid @enderror" id="note_minimum" name="note_minimum" value="{{ old('note_minimum', 10) }}" required>
                    @error('note_minimum')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="duree">Durée (en minutes)</label>
                    <input type="number" class="form-control @error('duree') is-invalid @enderror" id="duree" name="duree" value="{{ old('duree', 30) }}" required>
                    @error('duree')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Créer le quiz</button>
                    <a href="{{ route('professeur.quiz.index', $formation_id) }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection