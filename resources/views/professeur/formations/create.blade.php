@extends('adminlte::page')

@section('title', 'Nouvelle Formation')

@section('content_header')
    <h1>Nouvelle Formation</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('professeur.formations.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Titre</label>
                    <input type="text" name="titre" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Creer</button>
                <a href="{{ route('professeur.formations.index') }}" class="btn btn-secondary ml-2">Annuler</a>
            </form>
        </div>
    </div>
@endsection