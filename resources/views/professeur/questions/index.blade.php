@extends('adminlte::page')

@section('title', 'Questions')

@section('content_header')
    <h1>Banque de questions : {{ $formation->titre }}</h1>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <a href="{{ route('professeur.questions.create', $formation_id) }}" class="btn btn-primary">
                + Nouvelle Question
            </a>
            <a href="{{ route('professeur.formations.index') }}" class="btn btn-secondary ml-2">
                Retour aux formations
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Question</th>
                        <th>Reponses et notes</th>
                        <th>Note</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($questions as $question)
                    <tr>
                        <td>{{ $question->question }}</td>
                        <td>
                            @if($question->reponses->isNotEmpty())
                                <ul class="list-unstyled mb-0">
                                    @foreach($question->reponses as $reponse)
                                        <li>
                                            {{ $reponse->texte }}
                                            @if($reponse->est_correcte)
                                                <span class="badge badge-success">+{{ $reponse->note_accordee }}</span>
                                            @else
                                                <span class="badge badge-danger">-{{ $reponse->note_retranchee }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @elseif($question->choix)
                                <ul class="list-unstyled mb-0">
                                    @foreach($question->choix as $lettre => $texte)
                                        <li><strong>{{ strtoupper($lettre) }})</strong> {{ $texte }}
                                            @if(in_array($lettre, $question->bonne_reponse ?? []))
                                                <span class="badge badge-success">Correcte</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <em class="text-muted">Aucune reponse</em>
                            @endif
                        </td>
                        <td>{{ $question->note }}</td>
                        <td>
                            <a href="{{ route('professeur.questions.edit', [$formation_id, $question->id]) }}" class="btn btn-warning btn-sm">Modifier</a>
                            <form action="{{ route('professeur.questions.destroy', [$formation_id, $question->id]) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">Aucune question.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection