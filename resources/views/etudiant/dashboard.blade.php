@extends('adminlte::page')

@section('title', 'Dashboard Etudiant')

@section('content_header')
    <h1>Bienvenue, {{ auth()->user()->nom }} !</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Mes Formations</h3>
                </div>
                <div class="card-body">
                    <p>Consultez et rejoignez les formations disponibles.</p>
                    <a href="{{ route('etudiant.formations.index') }}" class="btn btn-primary">
                        Voir les formations
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Voir mes certifications</h3>
                </div>
                <div class="card-body">
                    <p>Accédez à vos certificats validés par l'administration.</p>
                    <a href="{{ route('etudiant.certifications.index') }}" class="btn btn-success">
                        Voir mes certifications
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection