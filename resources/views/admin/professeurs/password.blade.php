@extends('adminlte::page')

@section('title', 'Modifier mot de passe')

@section('content_header')
    <h1>Modifier le mot de passe du professeur</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.professeurs.password.update', $professeur->id) }}">
                @csrf

                <div class="form-group">
                    <label for="password">Mot de passe (12 caractères min, maj, min, chiffre)</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                    @error('password')<span class="text-danger">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmation du mot de passe</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.professeurs.index') }}" class="btn btn-default">Annuler</a>
            </form>
        </div>
    </div>
@endsection
