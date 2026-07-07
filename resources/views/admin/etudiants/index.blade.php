@extends('adminlte::page')

@section('title', 'Liste des étudiants')

@section('content_header')
    <h1>Liste des étudiants</h1>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('admin.etudiants.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Créer un compte étudiant
        </a>
        <a href="{{ route('admin.etudiants.exporter') }}" class="btn btn-warning ml-2">
            <i class="fas fa-file-excel"></i> Exporter en Excel
        </a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary ml-2">Retour au dashboard</a>
    </div>

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($etudiants as $etudiant)
                        <tr>
                            <td>{{ $etudiant->nom }}</td>
                            <td>{{ $etudiant->prenom }}</td>
                            <td>{{ $etudiant->email }}</td>
                            <td>
                                <a href="{{ route('admin.etudiants.edit', $etudiant->id) }}" class="btn btn-sm btn-primary">Modifier</a>
                                <a href="{{ route('admin.etudiants.password.edit', $etudiant->id) }}" class="btn btn-sm btn-warning ml-1">Modifier mot de passe</a>
                                <form action="{{ route('admin.etudiants.destroy', $etudiant->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger ml-1" onclick="return confirm('Supprimer cet étudiant ?');">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Aucun étudiant trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection