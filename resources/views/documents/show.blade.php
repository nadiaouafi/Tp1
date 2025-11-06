@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">
        {{ app()->getLocale() === 'fr' ? 'Modifier le document' : 'Edit Document' }}
    </h2>

    <form action="{{ route('documents.update', $document) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title_fr" class="form-label">Titre (FR)</label>
            <input type="text" name="title_fr" id="title_fr" class="form-control" value="{{ old('title_fr', $document->title_fr) }}" required>
        </div>

        <div class="mb-3">
            <label for="title_en" class="form-label">Title (EN)</label>
            <input type="text" name="title_en" id="title_en" class="form-control" value="{{ old('title_en', $document->title_en) }}" required>
        </div>

        <div class="mb-3">
            <label for="filename" class="form-label">
                {{ app()->getLocale() === 'fr' ? 'Nouveau fichier (optionnel)' : 'New file (optional)' }}
            </label>
            <input type="file" name="filename" id="filename" class="form-control">
            <p class="text-muted small mt-1">
                {{ app()->getLocale() === 'fr' ? 'Fichier actuel :' : 'Current file:' }}
                <a href="{{ asset('storage/' . $document->filename) }}" target="_blank">
                    {{ basename($document->filename) }}
                </a>
            </p>
        </div>

        <button type="submit" class="btn btn-primary">
            {{ app()->getLocale() === 'fr' ? 'Mettre à jour' : 'Update' }}
        </button>
        <a href="{{ route('documents.index') }}" class="btn btn-secondary">
            {{ app()->getLocale() === 'fr' ? 'Annuler' : 'Cancel' }}
        </a>
    </form>
</div>
@endsection