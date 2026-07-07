@extends('adminlte::page')

@section('title', $formation->titre)

@section('content_header')
    <h1>{{ $formation->titre }}</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Contenu de la formation</h3>
                </div>
                <div class="card-body">
                    <p>{{ $formation->description ?? 'Aucune description disponible.' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('etudiant.quiz.index', $formation->id) }}" class="btn btn-success">
            Passer le quiz
        </a>
        <a href="{{ route('etudiant.formations.index') }}" class="btn btn-secondary ml-2">
            Retour aux formations
        </a>
    </div>
@endsection