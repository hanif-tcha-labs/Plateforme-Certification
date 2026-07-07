@extends('adminlte::page')

@section('title', 'Modifier professeur')

@section('content_header')
    <h1>Modifier le professeur</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.professeurs.update', $professeur->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $professeur->nom) }}" required>
                    @error('nom')<span class="text-danger">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom', $professeur->prenom) }}" required>
                    @error('prenom')<span class="text-danger">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $professeur->email) }}" required>
                    @error('email')<span class="text-danger">{{ $message }}</span>@enderror
                </div>

                {{-- Password is changed via separate action --}}

                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('admin.professeurs.index') }}" class="btn btn-default">Annuler</a>
                <a href="{{ route('admin.professeurs.password.edit', $professeur->id) }}" class="btn btn-warning ml-2">Modifier mot de passe</a>
            </form>
        </div>
    </div>
@endsection