@extends('template')

@section('main')
    <main class="container my-5">
        <h2 class="mb-4 text-center">Gestion des Utilisateurs</h2>

        @if(session('success'))
            <div id="flash-message" class="alert alert-success alert-dismissible fade show shadow position-fixed top-0 end-0 m-3" style="z-index: 2000; min-width: 300px;" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mb-4 border-primary shadow-sm">
            <div class="card-header bg-primary text-white text-center fw-bold">
                <i class="bi bi-person-plus-fill me-2"></i> Nouvel Utilisateur
            </div>
            <div class="card-body">
                <form action="/web/utilisateurs" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label fw-bold d-block text-center">Code</label>
                            <input type="text" name="code_user" class="form-control text-center" placeholder="Ex: U001" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold d-block text-center">Nom</label>
                            <input type="text" name="nom_user" class="form-control text-center" placeholder="Nom" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold d-block text-center">Prénom</label>
                            <input type="text" name="prenom_user" class="form-control text-center" placeholder="Prénom" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold d-block text-center">Login</label>
                            <input type="text" name="login_user" class="form-control text-center" placeholder="Identifiant" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold d-block text-center">Mot de passe</label>
                            <input type="password" name="password_user" class="form-control text-center" placeholder="********" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold d-block text-center">Téléphone</label>
                            <input type="text" name="tel_user" class="form-control text-center" placeholder="Ex: 699000000" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold d-block text-center">Sexe</label>
                            <select name="sexe_user" class="form-select text-center" required>
                                <option value="M">Masculin</option>
                                <option value="F">Féminin</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold d-block text-center">Rôle</label>
                            <select name="role_user" class="form-select text-center" required>
                                <option value="client">Client</option>
                                <option value="technicien">Technicien</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold d-block text-center">État</label>
                            <select name="etat_user" class="form-select text-center" required>
                                <option value="actif">Actif</option>
                                <option value="inactif">Inactif</option>
                                <option value="bloquer">Bloquer</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($utilisateurs_list->isEmpty())
            <div class="alert alert-info text-center">Aucun utilisateur trouvé.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-bordered bg-white shadow-sm">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>Code</th>
                            <th>Nom & Prénom</th>
                            <th>Login</th>
                            <th>Téléphone</th>
                            <th>Rôle</th>
                            <th>État</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @foreach ($utilisateurs_list as $utilisateur)
                            <tr>
                                <td>{{ $utilisateur->code_user }}</td>
                                <td class="fw-bold">{{ $utilisateur->nom_user }} {{ $utilisateur->prenom_user }}</td>
                                <td>{{ $utilisateur->login_user }}</td>
                                <td>{{ $utilisateur->tel_user }}</td>
                                <td><span class="badge bg-secondary">{{ ucfirst($utilisateur->role_user) }}</span></td>
                                <td>
                                    <span class="badge {{ $utilisateur->etat_user == 'actif' ? 'bg-success' : ($utilisateur->etat_user == 'bloquer' ? 'bg-danger' : 'bg-warning') }}">
                                        {{ ucfirst($utilisateur->etat_user) }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning me-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editUserModal"
                                            data-code="{{ $utilisateur->code_user }}"
                                            data-nom="{{ $utilisateur->nom_user }}"
                                            data-prenom="{{ $utilisateur->prenom_user }}"
                                            data-login="{{ $utilisateur->login_user }}"
                                            data-tel="{{ $utilisateur->tel_user }}"
                                            data-sexe="{{ $utilisateur->sexe_user }}"
                                            data-role="{{ $utilisateur->role_user }}"
                                            data-etat="{{ $utilisateur->etat_user }}">
                                        <i class="bi bi-pencil">Modifier</i>
                                    </button>
                                    <form action="/web/utilisateurs/{{ $utilisateur->code_user }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet utilisateur ?')">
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
                {{ $utilisateurs_list->links() }}
            </div>
        @endif
    </main>

    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="editUserForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">Modifier l'Utilisateur</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3 text-center">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nom</label>
                                <input type="text" name="nom_user" id="edit_nom" class="form-control text-center" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Prénom</label>
                                <input type="text" name="prenom_user" id="edit_prenom" class="form-control text-center" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Téléphone</label>
                                <input type="text" name="tel_user" id="edit_tel" class="form-control text-center" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Rôle</label>
                                <select name="role_user" id="edit_role" class="form-select text-center">
                                    <option value="technicien">Technicien</option>
                                    <option value="client">Client</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3 mx-auto">
                                <label class="form-label fw-bold">État</label>
                                <select name="etat_user" id="edit_etat" class="form-select text-center">
                                    <option value="actif">Actif</option>
                                    <option value="inactif">Inactif</option>
                                    <option value="bloquer">Bloquer</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-warning fw-bold">Sauvegarder</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Gestion dynamique du Modal
        const editUserModal = document.getElementById('editUserModal');
        editUserModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const code = button.getAttribute('data-code');

            const form = document.getElementById('editUserForm');
            form.action = `/web/utilisateurs/${code}`;

            document.getElementById('edit_nom').value = button.getAttribute('data-nom');
            document.getElementById('edit_prenom').value = button.getAttribute('data-prenom');
            document.getElementById('edit_tel').value = button.getAttribute('data-tel');
            document.getElementById('edit_role').value = button.getAttribute('data-role');
            document.getElementById('edit_etat').value = button.getAttribute('data-etat');
        });

        // Disparition du message après 5 secondes
        setTimeout(function() {
            const flash = document.getElementById('flash-message');
            if (flash) {
                const alert = new bootstrap.Alert(flash);
                alert.close();
            }
        }, 5000);
    </script>
@endsection
