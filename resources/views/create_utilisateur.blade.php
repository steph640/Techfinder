@extends('template')

@section('main')
    <main class="container my-5">
        <h2 class="mb-4">Ajouter un utilisateur</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/web/utilisateurs" method="POST" class="w-75">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="code_user" class="form-label">Code Utilisateur</label>
                    <input type="text" class="form-control @error('code_user') is-invalid @enderror" id="code_user" name="code_user" value="{{ old('code_user') }}" required>
                    @error('code_user')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="login_user" class="form-label">Login</label>
                    <input type="text" class="form-control @error('login_user') is-invalid @enderror" id="login_user" name="login_user" value="{{ old('login_user') }}" required>
                    @error('login_user')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nom_user" class="form-label">Nom</label>
                    <input type="text" class="form-control @error('nom_user') is-invalid @enderror" id="nom_user" name="nom_user" value="{{ old('nom_user') }}" required>
                    @error('nom_user')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="prenom_user" class="form-label">Prénom</label>
                    <input type="text" class="form-control @error('prenom_user') is-invalid @enderror" id="prenom_user" name="prenom_user" value="{{ old('prenom_user') }}" required>
                    @error('prenom_user')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password_user" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control @error('password_user') is-invalid @enderror" id="password_user" name="password_user" required>
                    @error('password_user')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="tel_user" class="form-label">Téléphone</label>
                    <input type="text" class="form-control @error('tel_user') is-invalid @enderror" id="tel_user" name="tel_user" value="{{ old('tel_user') }}">
                    @error('tel_user')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="sexe_user" class="form-label">Sexe</label>
                    <select class="form-select @error('sexe_user') is-invalid @enderror" id="sexe_user" name="sexe_user">
                        <option value="">-- Sélectionner --</option>
                        <option value="M" {{ old('sexe_user') == 'M' ? 'selected' : '' }}>Masculin</option>
                        <option value="F" {{ old('sexe_user') == 'F' ? 'selected' : '' }}>Féminin</option>
                    </select>
                    @error('sexe_user')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="role_user" class="form-label">Rôle</label>
                    <input type="text" class="form-control @error('role_user') is-invalid @enderror" id="role_user" name="role_user" value="{{ old('role_user') }}">
                    @error('role_user')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="etat_user" class="form-label">État</label>
                    <input type="text" class="form-control @error('etat_user') is-invalid @enderror" id="etat_user" name="etat_user" value="{{ old('etat_user') }}">
                    @error('etat_user')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Créer</button>
                <a href="/web/utilisateurs" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </main>
@endsection
