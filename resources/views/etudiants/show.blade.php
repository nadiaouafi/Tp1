@extends('layouts.app')

@section('title', __('lang.details_title'))

@section('content')
<div class="container mt-2">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">{{ __('lang.details_title') }}</h4>
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">{{ __('lang.name') }}</dt>
                <dd class="col-sm-9">{{ $etudiant->nom }}</dd>

                <dt class="col-sm-3">{{ __('lang.address') }}</dt>
                <dd class="col-sm-9">{{ $etudiant->adresse ?? __('etudiants.not_specified') }}</dd>

                <dt class="col-sm-3">{{ __('lang.phone') }}</dt>
                <dd class="col-sm-9">{{ $etudiant->telephone ?? __('etudiants.not_specified') }}</dd>

                <dt class="col-sm-3">{{ __('lang.email') }}</dt>
                <dd class="col-sm-9">{{ $etudiant->email }}</dd>

                <dt class="col-sm-3">{{ __('lang.birthdate') }}</dt>
                <dd class="col-sm-9">
                    {{ $etudiant->date_naissance ? \Carbon\Carbon::parse($etudiant->date_naissance)->format('d/m/Y') : __('etudiants.not_specified') }}
                </dd>

                <dt class="col-sm-3">{{ __('lang.city') }}</dt>
                <dd class="col-sm-9">{{ $etudiant->ville->nom ?? __('etudiants.not_specified') }}</dd>
            </dl>
        </div>
        @auth
        <div class="card-footer bg-light d-flex justify-content-between">
            <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="btn btn-warning">{{ __('lang.edit') }}</a>

            <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('{{ __('lang.confirm_delete') }}')">
                    @lang('lang.delete')
                </button>
            </form>

        </div>
        @endauth

        <a href="{{ route('etudiants.index') }}" class="btn btn-secondary mt-2">{{ __('lang.back to list') }}</a>
    </div>
</div>
@endsection