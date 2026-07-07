@extends('adminlte::page')

@section('title', 'Quiz')

@section('content_header')
    <h1>Quiz de la formation</h1>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <a href="{{ route('professeur.quiz.create', $formation_id) }}" class="btn btn-primary">
                + Nouveau Quiz
            </a>
            <a href="{{ route('professeur.formations.index') }}" class="btn btn-secondary ml-2">
                Retour aux formations
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Titre</th>
                        <th>Questions/tentative</th>
                        <th>Note totale</th>
                        <th>Note minimum</th>
                        <th>Durée</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quizzes as $quiz)
                    <tr>
                        <td>{{ $quiz->titre }}</td>
                        <td>{{ $quiz->nombre_questions }}</td>
                        <td>{{ $quiz->note_totale ?? 20 }}</td>
                        <td>{{ $quiz->note_minimum }}</td>
                        <td>{{ $quiz->duree }} min</td>
                        <td>
                            <a href="{{ route('professeur.questions.index', $formation_id) }}" class="btn btn-info btn-sm">Banque questions</a>

                            {{-- Bouton Import Questions depuis Excel --}}
                            <a href="{{ route('professeur.quiz.import.form', [$formation_id, $quiz->id]) }}" class="btn btn-success btn-sm">Importer Questions</a>

                            <a href="{{ route('professeur.quiz.edit', [$formation_id, $quiz->id]) }}" class="btn btn-warning btn-sm">Modifier</a>
                            <form action="{{ route('professeur.quiz.destroy', [$formation_id, $quiz->id]) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Aucun quiz.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection