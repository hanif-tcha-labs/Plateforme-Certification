@extends('adminlte::page')

@section('title', 'Formations disponibles')

@section('content_header')
    <h1>Formations disponibles</h1>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 120px;"></th>
                        <th>Titre</th>
                        <th>Professeur</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($formations as $formation)
                    <tr>
                        <td style="text-align: center;">
                            <img src="{{ asset($formation->image ?? 'images/logoFormation.png') }}" alt="{{ $formation->titre }}" style="max-width: 100px; max-height: 80px;">
                        </td>
                        <td>{{ $formation->titre }}</td>
                        <td>{{ $formation->professeur->nom ?? 'N/A' }}</td>
                        <td>
                            @if(in_array($formation->id, $inscriptions))
                                <a href="{{ route('etudiant.formations.contenu', $formation->id) }}" class="btn btn-success btn-sm">
                                    Voir la formation
                                </a>
                            @else
                                <form action="{{ route('etudiant.formations.inscrire', $formation->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">S'inscrire</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">Aucune formation disponible.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection