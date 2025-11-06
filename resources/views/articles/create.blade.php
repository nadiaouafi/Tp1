@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ app()->getLocale() === 'fr' ? 'Créer un nouvel article' : 'Create a new article' }}</h2>

    <form action="{{ route('articles.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title_fr" class="form-label">Titre (FR)</label>
            <input type="text" name="title_fr" id="title_fr" class="form-control" value="{{ old('title_fr') }}" required>
            @error('title_fr') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="title_en" class="form-label">Title (EN)</label>
            <input type="text" name="title_en" id="title_en" class="form-control" value="{{ old('title_en') }}" required>
            @error('title_en') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="content_fr" class="form-label">Contenu (FR)</label>
            <textarea name="content_fr" id="content_fr" rows="5" class="form-control" required>{{ old('content_fr') }}</textarea>
            @error('content_fr') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="content_en" class="form-label">Content (EN)</label>
            <textarea name="content_en" id="content_en" rows="5" class="form-control" required>{{ old('content_en') }}</textarea>
            @error('content_en') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">
            {{ app()->getLocale() === 'fr' ? 'Publier' : 'Publish' }}
        </button>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary">
            {{ app()->getLocale() === 'fr' ? 'Annuler' : 'Cancel' }}
        </a>
    </form>
</div>
@endsection