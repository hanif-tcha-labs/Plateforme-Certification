@extends('adminlte::page')

@section('title', 'Gestion des formations')

@section('content_header')
    <h1>Toutes les formations</h1>
@endsection

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Retour au Dashboard</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 120px;"></th>
                        <th>Titre</th>
                        <th>Professeur</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($formations as $formation)
                        <tr>
                            <td style="text-align: center;">
                                <img src="{{ asset($formation->image ?? 'images/logoFormation.png') }}" alt="{{ $formation->titre }}" style="max-width: 100px; max-height: 80px;">
                            </td>
                            <td>{{ $formation->titre }}</td>
                            <td>{{ $formation->professeur->nom }}</td>
                            <td>
                                <span class="badge badge-{{ $formation->statut === 'validee' ? 'success' : ($formation->statut === 'rejetee' ? 'danger' : 'warning') }}">
                                    {{ ucfirst(str_replace('_', ' ', $formation->statut)) }}
                                </span>
                            </td>
                            <td>
                                @if($formation->statut === 'en_attente')
                                    <form method="POST" action="{{ route('admin.formations.valider', $formation->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Valider</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.formations.rejeter', $formation->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger">Rejeter</button>
                                    </form>
                                @else
                                    <span class="badge badge-{{ $formation->statut === 'validee' ? 'success' : 'danger' }}">
                                        {{ ucfirst(str_replace('_', ' ', $formation->statut)) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection