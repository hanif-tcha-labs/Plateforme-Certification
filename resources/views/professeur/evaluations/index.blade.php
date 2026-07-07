@extends('adminlte::page')

@section('title', 'Évaluations passées')

@section('content_header')
    <h1>Évaluations passées</h1>
@endsection

@section('content')
    <div class="mb-3">
        <a href="{{ route('professeur.dashboard') }}" class="btn btn-default">Retour au Dashboard</a>
        <a href="{{ route('professeur.formations.index') }}" class="btn btn-secondary">Retour aux Formations</a>
    </div>

    @if($evaluations->isEmpty())
        <div class="alert alert-info">Aucune évaluation n'a encore été passée pour vos formations.</div>
    @else
        <div class="card">
            <div class="card-body table-responsive p-0">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Formation</th>
                            <th>Quiz</th>
                            <th>Score obtenu</th>
                            <th>Score minimum</th>
                            <th>Validation admin</th>
                            <th>Certificat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($evaluations as $evaluation)
                            @php
                                $student = $evaluation->etudiant;
                                $quiz = $evaluation->quiz;
                                $formation = $quiz?->formation;
                                $scoreValue = $evaluation->note_finale ?? $evaluation->note ?? $evaluation->score_obtenu;
                                $score = $scoreValue !== null
                                    ? $scoreValue . ' / ' . ($quiz?->note_totale ?? 20)
                                    : '-';
                                $certificate = $certifications->get($evaluation->etudiant_id . '-' . ($formation?->id ?? '') . '-' . $evaluation->quiz_id);
                                $validation = 'En attente';
                                if ($certificate) {
                                    $validation = ucfirst(str_replace('_', ' ', $certificate->statut));
                                }
                                $validationClass = 'warning';
                                if ($certificate) {
                                    $validationClass = $certificate->statut === 'rejetee' ? 'danger' : 'success';
                                }
                            @endphp
                            <tr>
                                <td>{{ $student->nom ?? 'N/A' }} {{ $student->prenom ?? '' }}</td>
                                <td>{{ $formation->titre ?? 'N/A' }}</td>
                                <td>{{ $quiz->titre ?? 'Quiz' }}</td>
                                <td>{{ $score }}</td>
                                <td>{{ $quiz?->note_minimum ?? '-' }} / {{ $quiz?->note_totale ?? 20 }}</td>
                                <td>
                                    <span class="badge badge-{{ $validationClass }}">
                                        {{ $validation }}
                                    </span>
                                </td>
                                <td>
                                    @if($certificate)
                                        <a href="{{ route('certifications.voir', $certificate->id) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-info mr-1">
                                            Voir certificat
                                        </a>
                                        <a href="{{ route('certifications.telecharger', $certificate->id) }}" 
                                           class="btn btn-sm btn-success">
                                            Télécharger
                                        </a>
                                    @else
                                        <span class="text-muted">Pas de certificat</span>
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