@extends('adminlte::page')

@section('title', 'Mes Formations')

@section('content_header')
    <h1>Mes Formations</h1>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <a href="{{ route('professeur.formations.create') }}" class="btn btn-primary">
                + Nouvelle Formation
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 120px;"></th>
                        <th>Titre</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($formations as $formation)
                    <tr>
                        <td style="text-align: center;">
                            <img src="{{ asset($formation->image ?? 'images/logoFormation.png') }}" alt="{{ $formation->titre }}" style="max-width: 100px; max-height: 80px;">
                        </td>
                        <td>{{ $formation->titre }}</td>
                        <td>
                            @if($formation->statut === 'validee')
                                <span class="badge badge-success">Validee</span>
                            @elseif($formation->statut === 'en_attente')
                                <span class="badge badge-warning">En attente</span>
                            @else
                                <span class="badge badge-danger">Rejetee</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('professeur.questions.index', $formation->id) }}" class="btn btn-primary btn-sm">Banque questions</a>
                            <a href="{{ route('professeur.formations.edit', $formation->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                            <a href="{{ route('professeur.quiz.index', $formation->id) }}" class="btn btn-secondary btn-sm">Quiz</a>
                            <form action="{{ route('professeur.formations.destroy', $formation->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">Aucune formation.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection