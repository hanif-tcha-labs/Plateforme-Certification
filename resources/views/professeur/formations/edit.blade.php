@extends('adminlte::page')

@section('title', 'Modifier Formation')

@section('content_header')
    <h1>Modifier : {{ $formation->titre }}</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('professeur.formations.update', $formation->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Titre</label>
                    <input type="text" name="titre" class="form-control" value="{{ $formation->titre }}" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ $formation->description }}</textarea>
                </div>
                <button type="submit" class="btn btn-warning">Modifier</button>
                <a href="{{ route('professeur.formations.index') }}" class="btn btn-secondary ml-2">Annuler</a>
            </form>
        </div>
    </div>
@endsection