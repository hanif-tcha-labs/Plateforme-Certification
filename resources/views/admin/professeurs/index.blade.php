@extends('adminlte::page')

@section('title', 'Liste des professeurs')

@section('content_header')
    <h1>Liste des professeurs</h1>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('admin.professeurs.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Créer un compte professeur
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
                    @forelse($professeurs as $professeur)
                        <tr>
                            <td>{{ $professeur->nom }}</td>
                            <td>{{ $professeur->prenom }}</td>
                            <td>{{ $professeur->email }}</td>
                            <td>
                                <a href="{{ route('admin.professeurs.edit', $professeur->id) }}" class="btn btn-sm btn-primary">Modifier</a>
                                <a href="{{ route('admin.professeurs.password.edit', $professeur->id) }}" class="btn btn-sm btn-warning ml-1">Modifier mot de passe</a>
                                <form action="{{ route('admin.professeurs.destroy', $professeur->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger ml-1" onclick="return confirm('Supprimer ce professeur ?');">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Aucun professeur trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection