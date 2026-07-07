@extends('adminlte::page')

@section('title', 'Mes certifications')

@section('content_header')
    <h1>Mes certifications</h1>
@endsection

@section('content')
    <div class="mb-3">
        <a href="{{ route('etudiant.dashboard') }}" class="btn btn-default">Retour au Dashboard</a>
        <a href="{{ route('etudiant.formations.index') }}" class="btn btn-secondary">Voir les formations</a>
    </div>

    @if($certifications->isEmpty())
        <div class="alert alert-info">Vous n'avez encore aucune certification validée par l'administration.</div>
    @else
        <div class="card">
            <div class="card-body table-responsive p-0">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Formation</th>
                            <th>Quiz</th>
                            <th>Note</th>
                            <th>Date d'obtention</th>
                            <th>Certificat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($certifications as $certification)
                            <tr>
                                <td>{{ $certification->formation?->titre ?? 'N/A' }}</td>
                                <td>{{ $certification->quiz?->titre ?? 'N/A' }}</td>
                                <td>{{ $certification->note_finale ?? '-' }} / 20</td>
                                <td>{{ $certification->date_obtention ? \Carbon\Carbon::parse($certification->date_obtention)->format('d/m/Y') : '-' }}</td>
                                <td>
                                    @if($certification->fichier_pdf || $certification->pdf_path)
                                        <a href="{{ route('certifications.voir', $certification->id) }}" target="_blank" class="btn btn-sm btn-info mr-1">
                                            Voir le certificat
                                        </a>
                                        <a href="{{ route('certifications.telecharger', $certification->id) }}" class="btn btn-sm btn-success">
                                            Télécharger le certificat
                                        </a>
                                    @else
                                        <span class="text-muted">Pas de fichier</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
