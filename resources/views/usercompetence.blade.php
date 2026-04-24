@extends('template')

@section('main')
    <main class="container my-5">
        <h2 class="mb-4 text-center">Gestion des Compétences Utilisateurs</h2>

        @if(session('success'))
            <div id="flash-message" class="alert alert-success alert-dismissible fade show shadow position-fixed top-0 end-0 m-3" style="z-index: 2000; min-width: 300px;" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger text-center shadow-sm">{{ session('error') }}</div>
        @endif

        <div class="card mb-4 border-primary shadow-sm">
            <div class="card-header bg-primary text-white text-center fw-bold">
                <i class="bi bi-tools me-2"></i>Assigner une compétence
            </div>
            <div class="card-body">
                <form action="/web/usercompetences" method="POST">
                    @csrf
                    <div class="row g-3 justify-content-center">
                        <div class="col-md-4">
                            <label class="form-label fw-bold d-block text-center">Technicien</label>
                            <select name="code_user" class="form-select text-center" required>
                                <option value="">Choisir un utilisateur...</option>
                                @foreach($utilisateurs as $user)
                                    <option value="{{ $user->code_user }}">{{ $user->nom_user }} {{ $user->prenom_user }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold d-block text-center">Compétence</label>
                            <select name="code_comp" class="form-select text-center" required>
                                <option value="">Choisir une compétence...</option>
                                @foreach($competences as $comp)
                                    <option value="{{ $comp->code_comp }}">{{ $comp->label_comp }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Lier</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($user_competences->isEmpty())
            <div class="alert alert-info text-center">Aucune liaison trouvée.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-bordered bg-white shadow-sm text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Technicien</th>
                            <th>Compétence</th>
                            <th>Date d'ajout</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($user_competences as $uc)
                            <tr>
                                <td>{{ $uc->utilisateur->nom_user ?? 'N/A' }} {{ $uc->utilisateur->prenom_user ?? '' }}</td>
                                <td><span class="badge bg-primary">{{ $uc->competence->label_comp ?? 'N/A' }}</span></td>
                                <td>{{ $uc->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <form action="/web/usercompetences/{{ $uc->id }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette liaison ?')">
                                            <i class="bi bi-trash">Supprimer</i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $user_competences->links() }}
            </div>
        @endif
    </main>

    <script>
        setTimeout(function() {
            const flash = document.getElementById('flash-message');
            if (flash) {
                const alert = new bootstrap.Alert(flash);
                alert.close();
            }
        }, 5000);
    </script>
@endsection
