@extends('template')

@section('main')
    <main class="container my-5">
        <h2 class="mb-4">Ajouter une compétence</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/web/competences" method="POST" class="w-50">
            @csrf
            <div class="mb-3">
                <label for="label_comp" class="form-label">Label</label>
                <input type="text" class="form-control @error('label_comp') is-invalid @enderror" id="label_comp" name="label_comp" value="{{ old('label_comp') }}" required>
                @error('label_comp')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description_comp" class="form-label">Description</label>
                <textarea class="form-control @error('description_comp') is-invalid @enderror" id="description_comp" name="description_comp" rows="4">{{ old('description_comp') }}</textarea>
                @error('description_comp')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Créer</button>
                <a href="/web/competences" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </main>
@endsection
