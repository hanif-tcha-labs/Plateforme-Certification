@extends('adminlte::page')

@section('title', 'Vérification du certificat')

@section('content_header')
    <h1>Vérification du certificat</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-8">
                    {{-- Informations principales de vérification affichées à partir de la certification. --}}
                    <p><strong>Candidat :</strong>
                        {{ strtoupper($certification->etudiant->nom) }} {{ ucfirst($certification->etudiant->prenom) }}</p>
                    <p><strong>Formation :</strong>
                        {{ $certification->formation?->titre ?? 'N/A' }}</p>
                    <p><strong>Score obtenu :</strong>
                        {{ $certification->note_finale !== null ? $certification->note_finale . ' / 20' : 'N/A' }}</p>
                    <p><strong>Date de délivrance :</strong>
                        {{ $certification->date_obtention ? \Carbon\Carbon::parse($certification->date_obtention)->format('d/m/Y') : 'N/A' }}</p>
                    <p><strong>Numéro du certificat :</strong>
                        {{ $certification->numero_certificat ?? __('N/A') }}</p>
                </div>
            </div>
        </div>
    </div>
@stop
