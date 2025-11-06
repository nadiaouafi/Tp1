@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ app()->getLocale() === 'fr' ? 'Modifier l’article' : 'Edit Article' }}</h2>

    <form action="{{ route('articles.update', $article) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title_fr" class="form-label">Titre (FR)</label>
            <input type="text" name="title_fr" id="title_fr" class="form-control" value="{{ old('title_fr', $article->title_fr) }}" required>
        </div>

        <div class="mb-3">
            <label for="title_en" class="form-label">Title (EN)</label>
            <input type="text" name="title_en" id="title_en" class="form-control" value="{{ old('title_en', $article->title_en) }}" required>
        </div>

        <div class="mb-3">
            <label for="content_fr" class="form-label">Contenu (FR)</label>
            <textarea name="content_fr" id="content_fr" rows="5" class="form-control" required>{{ old('content_fr', $article->content_fr) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="content_en" class="form-label">Content (EN)</label>
            <textarea name="content_en" id="content_en" rows="5" class="form-control" required>{{ old('content_en', $article->content_en) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            {{ app()->getLocale() === 'fr' ? 'Mettre à jour' : 'Update' }}
        </button>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary">
            {{ app()->getLocale() === 'fr' ? 'Annuler' : 'Cancel' }}
        </a>
    </form>
</div>
@endsection