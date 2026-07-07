@extends('adminlte::page')

@section('title', 'Liste des évaluations')

@section('content_header')
    <h1>Liste des évaluations</h1>
@endsection

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Retour au Dashboard</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($evaluations->isEmpty())
        <div class="alert alert-info">Aucune évaluation n'a encore été passée.</div>
    @else
        <div class="card">
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>Étudiant</th>
                            <th>Formation</th>
                            <th>Quiz</th>
                            <th>Date de passage</th>
                            <th>Score obtenu</th>
                            <th>Score minimum</th>
                            <th>Statut</th>
                            <th>Validation</th>
                            <th>Certificat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($evaluations as $evaluation)
                            @php
                                $student = $evaluation->etudiant;
                                $quiz = $evaluation->quiz;
                                $formation = $quiz?->formation;
                                $scoreValue = $evaluation->note_finale ?? $evaluation->note;
                                $score = $scoreValue !== null ? $scoreValue . ' / ' . ($quiz->note_totale ?? 20) : '-';
                                $minScore = $quiz?->note_minimum !== null ? $quiz->note_minimum . ' / ' . ($quiz->note_totale ?? 20) : '-';
                                $certificateKey = $evaluation->etudiant_id . '-' . ($formation?->id ?? '') . '-' . $evaluation->quiz_id;
                                $certificate = $certifications->get($certificateKey);
                                $validation = 'En attente';
                                if ($certificate) {
                                    if ($certificate->statut === 'validee_admin') {
                                        $validation = 'Validé';
                                    } elseif ($certificate->statut === 'rejetee') {
                                        $validation = 'Rejeté';
                                    } else {
                                        $validation = ucfirst(str_replace('_', ' ', $certificate->statut));
                                    }
                                }
                            @endphp
                            <tr>
                                <td>{{ $student->nom ?? 'N/A' }} {{ $student->prenom ?? '' }}</td>
                                <td>{{ $formation->titre ?? 'N/A' }}</td>
                                <td>{{ $quiz->titre ?? 'Quiz' }}</td>
                                <td>{{ $evaluation->date_passage ? \Carbon\Carbon::parse($evaluation->date_passage)->format('d/m/Y H:i') : '-' }}</td>
                                <td>{{ $score }}</td>
                                <td>{{ $minScore }}</td>
                                <td>
                                    <span class="badge badge-{{ $evaluation->statut === 'termine' ? 'success' : 'warning' }}">
                                        {{ $evaluation->statut === 'termine' ? 'Terminé' : 'En cours' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $certificate ? ($certificate->statut === 'rejetee' ? 'danger' : 'success') : 'warning' }}">
                                        {{ $validation }}
                                    </span>
                                </td>
                                <td>
                                    @if($certificate)
                                        @if($certificate->statut === 'validee_admin')
                                            <a href="{{ route('certifications.voir', $certificate->id) }}" target="_blank" class="btn btn-sm btn-info mr-1 mb-1">
                                                Voir certificat
                                            </a>
                                            <a href="{{ route('certifications.telecharger', $certificate->id) }}" class="btn btn-sm btn-success mb-1">
                                                Télécharger le certificat
                                            </a>
                                        @elseif($certificate->statut === 'rejetee')
                                            <span class="text-danger">Rejeté</span>
                                        @else
                                            @if($evaluation->statut === 'termine')
                                                <form method="POST" action="{{ route('admin.evaluations.valider', $evaluation->id) }}" style="display:inline-block; margin-right:5px;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success">Valider</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.evaluations.rejeter', $evaluation->id) }}" style="display:inline-block;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">Rejeter</button>
                                                </form>
                                            @else
                                                <span class="text-muted">En attente</span>
                                            @endif
                                        @endif
                                    @else
                                        @if($evaluation->statut === 'termine')
                                            <form method="POST" action="{{ route('admin.evaluations.valider', $evaluation->id) }}" style="display:inline-block; margin-right:5px;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">Valider</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.evaluations.rejeter', $evaluation->id) }}" style="display:inline-block;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger">Rejeter</button>
                                            </form>
                                        @else
                                            <span class="text-muted">En attente</span>
                                        @endif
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