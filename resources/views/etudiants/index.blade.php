@extends('layouts.app')

@section('content')
<h1 class="mb-4">@lang('lang.student_list_title')</h1>

<a href="{{ route('etudiants.create') }}" class="btn btn-primary mb-3">
    @lang('lang.add_student')
</a>

<table class="table table-striped table-hover align-middle">
    <thead class="table-primary">
        <tr>
            <th>@lang('lang.name')</th>
            <th>@lang('lang.email')</th>
            <th>@lang('lang.phone')</th>
            <th>@lang('lang.city')</th>
            <th>@lang('lang.actions')</th>
        </tr>
    </thead>
    <tbody>
        @foreach($etudiants as $etudiant)
        <tr>
            <td>{{ $etudiant->nom }}</td>
            <td>{{ $etudiant->email }}</td>
            <td>{{ $etudiant->telephone }}</td>
            <td>{{ $etudiant->ville->nom ?? '' }}</td>
            <td>
                <a href="{{ route('etudiants.show', $etudiant->id) }}" class="btn btn-info btn-sm">
                    @lang('lang.view')
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Pagination -->
<div class="mt-3">
    {{ $etudiants->links() }}
</div>
@endsection