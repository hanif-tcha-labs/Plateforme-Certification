@extends('adminlte::page')

@section('title', 'Importer Questions')

@section('content_header')
    <h1>Importer des Questions depuis Excel</h1>
@endsection

@section('content')

    {{-- Formulaire import --}}
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Quiz : {{ $quiz->titre }}</h3>
        </div>
        <div class="card-body">

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST"
                  action="{{ route('professeur.quiz.import', [$formation->id, $quiz->id]) }}"
                  enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Choisir le fichier</label>
                    <div class="input-group">
                        <input type="text"
                               class="form-control"
                               id="nom-fichier"
                               placeholder="Aucun fichier choisi..."
                               readonly>
                        <div class="input-group-append">
                            <button type="button"
                                    class="btn btn-info"
                                    onclick="document.getElementById('fichier-input').click()">
                                Parcourir
                            </button>
                        </div>
                    </div>
                    <input type="file"
                           id="fichier-input"
                           name="fichier"
                           accept=".xlsx,.xls,.csv"
                           style="display:none"
                           required>
                    <small class="text-muted">
                        Formats acceptes : .xlsx, .xls, .csv
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">
                    Importer
                </button>
                <a href="{{ route('professeur.questions.index', $formation->id) }}"
                   class="btn btn-secondary ml-2">
                    Annuler
                </a>
            </form>
        </div>
    </div>

    {{-- Format attendu --}}
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Format du fichier Excel attendu</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-sm table-bordered mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>question</th>
                        <th>note</th>
                        <th>a</th>
                        <th>correct_a</th>
                        <th>note_accordee_a</th>
                        <th>note_retranchee_a</th>
                        <th>b</th>
                        <th>correct_b</th>
                        <th>note_accordee_b</th>
                        <th>note_retranchee_b</th>
                        <th>c (optionnel)</th>
                        <th>correct_c</th>
                        <th>...</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-active">
                        <td><i>Texte question</i></td>
                        <td><i>Note totale</i></td>
                        <td><i>Reponse A</i></td>
                        <td><i>oui/non</i></td>
                        <td><i>Points accordes</i></td>
                        <td><i>Points retranches</i></td>
                        <td><i>Reponse B</i></td>
                        <td><i>oui/non</i></td>
                        <td><i>Points accordes</i></td>
                        <td><i>Points retranches</i></td>
                        <td><i>Reponse C</i></td>
                        <td><i>oui/non</i></td>
                        <td><i>...</i></td>
                    </tr>
                    <tr class="table-warning">
                        <td>Laravel est ?</td>
                        <td>2</td>
                        <td>Framework PHP</td>
                        <td>oui</td>
                        <td>2</td>
                        <td>0</td>
                        <td>Langage</td>
                        <td>non</td>
                        <td>0</td>
                        <td>0.5</td>
                        <td>CMS</td>
                        <td>non</td>
                        <td>...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

@endsection

@section('js')
<script>
    document.getElementById('fichier-input').addEventListener('change', function(e) {
        var fileName = e.target.files[0].name;
        document.getElementById('nom-fichier').value = fileName;
    });
</script>
@endsection