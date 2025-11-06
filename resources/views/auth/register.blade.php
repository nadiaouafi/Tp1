@extends('layouts.app')

@section('content')
<div class="col-md-8 mx-auto">
    <h2 class="mb-4 text-center">@lang('lang.register_title')</h2>

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label>@lang('lang.lastname')</label>
                <input type="text" name="nom" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>@lang('lang.firstname')</label>
                <input type="text" name="prenom" class="form-control" required>
            </div>
        </div>

        <div class="mt-3">
            <label>@lang('lang.username')</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mt-3">
            <label>@lang('lang.email')</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mt-3">
            <label>@lang('lang.password')</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mt-3">
            <label>@lang('lang.password_confirm')</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <div class="mt-3">
            <label>@lang('lang.phone')</label>
            <input type="text" name="telephone" class="form-control">
        </div>

        <div class="mt-3">
            <label>@lang('lang.address')</label>
            <input type="text" name="adresse" class="form-control">
        </div>

        <button class="btn btn-success w-100 mt-4">@lang('lang.register_button')</button>
    </form>
</div>
@endsection