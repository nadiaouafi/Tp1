@extends('layouts.app')

@section('title', __('lang.welcome_title'))

@section('content')
<div class="container text-center mt-5">

    <h1 class="mb-4">{{ __('lang.welcome_title') }}</h1>
    <p class="lead mb-3">{{ __('lang.welcome_description') }}</p>
    <p class="mb-5">{{ __('lang.welcome_explore') }}</p>

    <div class="d-flex justify-content-center gap-3">
        <a href="{{ route('articles.index') }}" class="btn btn-primary">{{ __('lang.btn_articles') }}</a>
        <a href="{{ route('documents.index') }}" class="btn btn-secondary">{{ __('lang.btn_documents') }}</a>
        <a href="{{ route('etudiants.index') }}" class="btn btn-success">{{ __('lang.btn_forum') }}</a>
    </div>

</div>
@endsection