@extends('adminlte::page')

@section('title', 'Importer des étudiants')

@section('content_header')
    <h1>Importer des étudiants depuis Excel</h1>
@endsection

@section('content')

    {{-- Formulaire import --}}
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Importer des comptes étudiants</h3>
        </div>
        <div class="card-body">

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST"
                  action="{{ route('admin.etudiants.import') }}"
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
                        Formats acceptés : .xlsx, .xls, .csv
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">
                    Importer
                </button>
                <a href="{{ route('admin.etudiants.create') }}"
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
                        <th>nom</th>
                        <th>prenom</th>
                        <th>email</th>
                        <th>mot_de_passe</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-active">
                        <td><i>Nom de famille</i></td>
                        <td><i>Prénom</i></td>
                        <td><i>adresse@ensias.ma</i></td>
                        <td><i>MotDePasse (optionnel)</i></td>
                    </tr>
                    <tr class="table-warning">
                        <td>Benali</td>
                        <td>Youssef</td>
                        <td>youssef.benali@ensias.ma</td>
                        <td>Password123</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <div class="alert alert-warning mb-0">
                <i class="fas fa-exclamation-triangle"></i>
                Si <strong>mot_de_passe</strong> est vide, le mot de passe par défaut sera <strong>Password123</strong>
            </div>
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