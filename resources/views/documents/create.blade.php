@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">
        {{ app()->getLocale() === 'fr' ? 'Partager un nouveau document' : 'Share a new document' }}
    </h2>

    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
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
            <label for="filename" class="form-label">
                {{ app()->getLocale() === 'fr' ? 'Fichier (PDF, DOC, ZIP)' : 'File (PDF, DOC, ZIP)' }}
            </label>
            <input type="file" name="filename" id="filename" class="form-control" required>
            @error('filename') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">
            {{ app()->getLocale() === 'fr' ? 'Publier' : 'Upload' }}
        </button>
        <a href="{{ route('documents.index') }}" class="btn btn-secondary">
            {{ app()->getLocale() === 'fr' ? 'Annuler' : 'Cancel' }}
        </a>
    </form>
</div>
@endsection