@extends('adminlte::page')

@section('title', 'Dashboard Professeur')

@section('content_header')
    <h1>Bienvenue, Professeur {{ auth()->user()->nom }} !</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Mes Formations</h3>
                </div>
                <div class="card-body">
                    <p>Gerez vos formations, et quiz.</p>
                    <a href="{{ route('professeur.formations.index') }}" class="btn btn-success">
                        Voir mes formations
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">Voir les évaluations passées</h3>
                </div>
                <div class="card-body">
                    <p>Consultez les résultats des étudiants pour les quiz de vos formations.</p>
                    <a href="{{ route('professeur.evaluations.index') }}" class="btn btn-warning">
                        Voir les évaluations passées
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection