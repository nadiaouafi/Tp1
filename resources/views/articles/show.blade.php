@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm p-4">
        <h2>{{ app()->getLocale() === 'fr' ? $article->title_fr : $article->title_en }}</h2>
        <p class="text-muted">
            {{ app()->getLocale() === 'fr' ? 'Publié par' : 'Posted by' }}
            <strong>{{ $article->user->name }}</strong> |
            {{ $article->created_at->format('d/m/Y') }}
        </p>
        <hr>
        <p>{{ app()->getLocale() === 'fr' ? $article->content_fr : $article->content_en }}</p>
    </div>

    <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary mt-3">
        {{ app()->getLocale() === 'fr' ? 'Retour' : 'Back' }}
    </a>
</div>
@endsection