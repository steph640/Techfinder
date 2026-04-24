@extends('template')

@section('main')
    <main class="container my-5">
        <h2 class="mb-4 text-center">Gestion des Interventions</h2>

        @if(session('success'))
            <div id="flash-message" class="alert alert-success alert-dismissible fade show shadow position-fixed top-0 end-0 m-3" style="z-index: 2000; min-width: 300px;" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mb-4 border-primary shadow-sm">
            <div class="card-header bg-primary text-white text-center fw-bold">
                <i class="bi bi-tools me-2"></i> Nouvelle Intervention
            </div>
            <div class="card-body">
                <form action="/web/interventions" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label fw-bold d-block text-center">Date</label>
                            <input type="date" name="date_int" class="form-control text-center" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold d-block text-center">Client</label>
                            <select name="code_user_client" class="form-select text-center" required>
                                <option value="">Choisir...</option>
                                @foreach($clients as $c)
                                    <option value="{{ $c->code_user }}">{{ $c->nom_user }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold d-block text-center">Technicien</label>
                            <select name="code_user_techn" class="form-select text-center" required>
                                <option value="">Choisir...</option>
                                @foreach($techniciens as $t)
                                    <option value="{{ $t->code_user }}">{{ $t->nom_user }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold d-block text-center">Compétence</label>
                            <select name="code_comp" class="form-select text-center" required>
                                <option value="">Choisir...</option>
                                @foreach($competences as $comp)
                                    <option value="{{ $comp->code_comp }}">{{ $comp->label_comp }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold d-block text-center">Note (0-10)</label>
                            <input type="number" name="note_int" min="0" max="10" class="form-control text-center">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold d-block text-center">Commentaire</label>
                            <input type="text" name="commentaire_int" class="form-control text-center" placeholder="Détails de l'intervention...">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Enregistrer</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($interventions_list->isEmpty())
            <div class="alert alert-info text-center">Aucune intervention trouvée.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-bordered bg-white shadow-sm text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Technicien</th>
                            <th>Compétence</th>
                            <th>Note</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($interventions_list as $int)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($int->date_int)->format('d/m/Y') }}</td>
                                <td>{{ $int->client->nom_user ?? 'N/A' }}</td>
                                <td>{{ $int->technicien->nom_user ?? 'N/A' }}</td>
                                <td>{{ $int->competence->label_comp ?? 'N/A' }}</td>
                                <td><span class="badge bg-info text-dark">{{ $int->note_int ?? '-' }} / 10</span></td>
                                <td>
                                    <form action="/web/interventions/{{ $int->code_int }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer l`intervention ?')">
                                            <i class="bi bi-trash">Supprimer</i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $interventions_list->links() }}
            </div>
        @endif
    </main>
@endsection
