@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 text-center">
        {{ app()->getLocale() === 'fr' ? 'Forum des articles' : 'Article Forum' }}
    </h1>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="text-end mb-3">
        <a href="{{ route('articles.create') }}" class="btn btn-primary">
            {{ app()->getLocale() === 'fr' ? 'Nouvel article' : 'New Article' }}
        </a>
    </div>

    @foreach ($articles as $article)
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <h4>{{ app()->getLocale() === 'fr' ? $article->title_fr : $article->title_en }}</h4>
            <p class="text-muted small">
                {{ app()->getLocale() === 'fr' ? 'Publié par' : 'Posted by' }}
                <strong>{{ $article->user->name }}</strong> |
                {{ $article->created_at->format('d/m/Y') }}
            </p>
            <p>{{ Str::limit(app()->getLocale() === 'fr' ? $article->content_fr : $article->content_en, 200) }}</p>
            <a href="{{ route('articles.show', $article) }}" class="btn btn-outline-primary btn-sm">
                {{ app()->getLocale() === 'fr' ? 'Lire la suite' : 'Read more' }}
            </a>
            @if ($article->user_id === Auth::id())
            <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning btn-sm">
                {{ app()->getLocale() === 'fr' ? 'Modifier' : 'Edit' }}
            </a>
            <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Confirmer la suppression ?')">
                    {{ app()->getLocale() === 'fr' ? 'Supprimer' : 'Delete' }}
                </button>
            </form>
            @endif
        </div>
    </div>
    @endforeach

    <div class="d-flex justify-content-center mt-4">
        {{ $articles->links() }}
    </div>
</div>
@endsection