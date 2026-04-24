@extends('template')

@section('main')
    <main class="container my-5">
        <h2 class="mb-4 text-center">Gestion des Compétences</h2>

        @if(session('success'))
            <div id="flash-message" class="alert alert-success alert-dismissible fade show shadow position-fixed top-0 end-0 m-3" style="z-index: 1050; min-width: 300px;" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mb-4 border-primary shadow-sm">
            <div class="card-header bg-primary text-white text-center fw-bold ">
                <i class="bi bi-tools me-2"></i> Nouvelle Compétence
            </div>
            <div class="card-body">
                <form action="/web/competences" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4 text-center">
                            <label for="label_comp" class="form-label fw-bold">Label</label>
                            <input type="text" id="label_comp" name="label_comp" class="form-control" placeholder="Ex: PHP, Java, Réseau..." required>
                        </div>
                        <div class="col-md-6 text-center">
                            <label for="description_comp" class="form-label fw-bold">Description</label>
                            <input type="text" id="description_comp" name="description_comp" class="form-control" placeholder="Description courte de la compétence">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-plus-lg">Ajouter</i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if ($competences_list->isEmpty())
            <div class="alert alert-info text-center">Aucune compétence trouvée.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-bordered bg-white shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>Code</th>
                            <th>Label</th>
                            <th>Description</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($competences_list as $competence)
                            <tr>
                                <td>{{ $competence->code_comp }}</td>
                                <td>{{ $competence->label_comp }}</td>
                                <td>{{ $competence->description_comp }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal"
                                            data-code="{{ $competence->code_comp }}"
                                            data-label="{{ $competence->label_comp }}"
                                            data-description="{{ $competence->description_comp }}">
                                        <i class="bi bi-pencil">Modifier</i>
                                    </button>

                                    <form action="/web/competences/{{ $competence->code_comp }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette compétence ?')">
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
                {{ $competences_list->links() }}
            </div>
        @endif
    </main>

    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Modifier la compétence</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Label</label>
                            <input type="text" name="label_comp" id="edit_label" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description_comp" id="edit_description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">Mettre à jour</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // 1. Remplissage dynamique du modal de modification
        const editModal = document.getElementById('editModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            // Récupération des infos depuis les attributs 'data-' du bouton
            const code = button.getAttribute('data-code');
            const label = button.getAttribute('data-label');
            const description = button.getAttribute('data-description');

            // Mise à jour de l'URL du formulaire et des champs
            const form = editModal.querySelector('#editForm');
            form.action = `/web/competences/${code}`;

            editModal.querySelector('#edit_label').value = label;
            editModal.querySelector('#edit_description').value = description;
        });

        // 2. Disparition automatique du message après 5 secondes
        setTimeout(function() {
            const flashMessage = document.getElementById('flash-message');
            if (flashMessage) {
                // Utilisation de l'API de Bootstrap pour fermer proprement
                const alert = new bootstrap.Alert(flashMessage);
                alert.close();
            }
        }, 5000);
    </script>
@endsection
