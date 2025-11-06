@extends('layouts.app')
@section('title', __('messages.login_title'))

@section('content')

@if(!$errors->isEmpty())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<h1 class="mt-5 mb-4 text-center">@lang('lang.login_title')</h1>

<div class="row justify-content-center mt-5 mb-5">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">@lang('lang.login_title')</h5>
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label">@lang('lang.login_email')</label>
                        <input type="text" class="form-control" id="username" name="email" value="{{ old('email') }}">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">@lang('lang.login_password')</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">@lang('lang.login_button')</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection