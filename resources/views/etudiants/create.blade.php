@extends('layouts.app')

@section('content')
<h1 class="mb-4">@lang('lang.add_student_title')</h1>

@if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('etudiants.store') }}" method="POST" class="mt-4">
    @csrf

    <div class="mb-3">
        <label class="form-label">@lang('lang.name')</label>
        <input type="text" name="nom" value="{{ old('nom') }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">@lang('lang.address')</label>
        <input type="text" name="adresse" value="{{ old('adresse') }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">@lang('lang.phone')</label>
        <input type="text" name="telephone" value="{{ old('telephone') }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">@lang('lang.email')</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">@lang('lang.birthdate')</label>
        <input type="date" name="date_naissance" value="{{ old('date_naissance') }}" class="form-control">
    </div>

    <div class="mb-3">
        <label for="ville_id" class="form-label">@lang('lang.city')</label>
        <select name="ville_id" id="ville_id" class="form-select" required>
            <option value="">@lang('lang.select_city')</option>
            @foreach($villes as $ville)
            <option value="{{ $ville->id }}" {{ old('ville_id') == $ville->id ? 'selected' : '' }}>
                {{ $ville->nom }}
            </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">@lang('lang.save')</button>
    <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">@lang('lang.cancel')</a>
</form>
@endsection