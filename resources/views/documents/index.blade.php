@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 text-center">
        {{ app()->getLocale() === 'fr' ? 'Répertoire de documents' : 'Document Repository' }}
    </h1>

    @if (session('success'))
    <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="text-end mb-3">
        <a href="{{ route('documents.create') }}" class="btn btn-primary">
            {{ app()->getLocale() === 'fr' ? 'Partager un document' : 'Share a document' }}
        </a>
    </div>

    <table class="table table-striped table-bordered shadow-sm">
        <thead class="table-blue">
            <tr>
                <th>{{ app()->getLocale() === 'fr' ? 'Titre' : 'Title' }}</th>
                <th>{{ app()->getLocale() === 'fr' ? 'Auteur' : 'Author' }}</th>
                <th>{{ app()->getLocale() === 'fr' ? 'Date de publication' : 'Date Published' }}</th>
                <th>{{ app()->getLocale() === 'fr' ? 'Fichier' : 'File' }}</th>
                <th>{{ app()->getLocale() === 'fr' ? 'Actions' : 'Actions' }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($documents as $document)
            <tr>
                <td>{{ app()->getLocale() === 'fr' ? $document->title_fr : $document->title_en }}</td>
                <td>{{ $document->user->name }}</td>
                <td>{{ $document->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ asset('storage/' . $document->filename) }}" target="_blank" class="btn btn-outline-info btn-sm">
                        {{ app()->getLocale() === 'fr' ? 'Télécharger' : 'Download' }}
                    </a>
                </td>
                <td>
                    @if ($document->user_id === Auth::id())
                    <a href="{{ route('documents.edit', $document) }}" class="btn btn-warning btn-sm">
                        {{ app()->getLocale() === 'fr' ? 'Modifier' : 'Edit' }}
                    </a>
                    <form action="{{ route('documents.destroy', $document) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            {{ app()->getLocale() === 'fr' ? 'Supprimer' : 'Delete' }}
                        </button>
                    </form>

                    @else
                    <span class="text-muted small">
                        {{ app()->getLocale() === 'fr' ? 'Lecture seule' : 'Read only' }}
                    </span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-4">
        {{ $documents->links() }}
    </div>
</div>
@endsection