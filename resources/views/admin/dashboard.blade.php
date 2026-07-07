@extends('adminlte::page')

@section('title', 'Dashboard Admin')

@section('content_header')
    <h1>Bienvenue, {{ auth()->user()->nom }} !</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-4 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $pendingFormations }}</h3>
                    <p>Formations en attente</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <a href="{{ route('admin.formations.index') }}" class="small-box-footer">
                    Voir les formations <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-4 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $evaluationsCount }}</h3>
                    <p>Évaluations enregistrées</p>
                </div>
                <div class="icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <a href="{{ route('admin.evaluations.index') }}" class="small-box-footer">
                    Voir les évaluations <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $certificationsCount }}</h3>
                    <p>Certificats validés</p>
                </div>
                <div class="icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <a href="{{ route('admin.evaluations.index') }}" class="small-box-footer">
                    Voir les certificats <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        
    </div>

    <div class="row">
        <div class="col-lg-6 col-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Gérer les Professeurs</h3>
                </div>
                <div class="card-body">
                    <p>Créer un compte professeur ou gérer les professeurs existants.</p>
                    <a href="{{ route('admin.professeurs.create') }}" class="btn btn-success mr-2">
                        <i class="fas fa-plus"></i> Créer un compte professeur
                    </a>
                    <a href="{{ route('admin.professeurs.index') }}" class="btn btn-info">
                        <i class="fas fa-list"></i> Voir la liste des professeurs
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-12">
            <div class="card card-secondary">
                <div class="card-header">
                    <h3 class="card-title">Gérer les Étudiants</h3>
                </div>
                <div class="card-body">
                    <p>Créer un compte étudiant ou gérer les étudiants existants.</p>
                    <a href="{{ route('admin.etudiants.create') }}" class="btn btn-success mr-2">
                        <i class="fas fa-plus"></i> Créer un compte étudiant
                    </a>
                    <a href="{{ route('admin.etudiants.index') }}" class="btn btn-info">
                        <i class="fas fa-list"></i> Voir la liste des étudiants
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection