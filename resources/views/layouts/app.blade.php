<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Maisonneuve - Gestion des étudiants')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body class="bg-light">

    @php $locale = session()->get('locale'); @endphp


    <nav class="navbar navbar-expand bg-primary navbar-dark shadow-sm py-3">
        <div class="container d-flex justify-content-between align-items-center">

            <a class="navbar-brand fw-bold text-white" href="{{ url('/') }}">
                @lang('lang.Maisonneuve')
            </a>

            <ul class="navbar-nav d-flex flex-row gap-4">


                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="etudiantsDropdown" role="button" data-bs-toggle="dropdown">
                        @lang('lang.Étudiants')
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('etudiants.index') }}">@lang('lang.Voir la liste')</a></li>
                        <li><a class="dropdown-item" href="{{ route('etudiants.create') }}">@lang('lang.Ajouter un étudiant')</a></li>
                    </ul>
                </li>


                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="articlesDropdown" role="button" data-bs-toggle="dropdown">
                        @lang('lang.Articles')
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('articles.index') }}">@lang('lang.Voir les articles')</a></li>
                        <li><a class="dropdown-item" href="{{ route('articles.create') }}">@lang('lang.Ajouter un article')</a></li>
                    </ul>
                </li>


                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="documentsDropdown" role="button" data-bs-toggle="dropdown">
                        @lang('lang.Documents')
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('documents.index') }}">@lang('lang.Voir les documents')</a></li>
                        <li><a class="dropdown-item" href="{{ route('documents.create') }}">@lang('lang.Ajouter un document')</a></li>
                    </ul>
                </li>


                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="langDropdown" role="button" data-bs-toggle="dropdown">
                        🌐 {{ strtoupper(app()->getLocale()) }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('lang', 'fr') }}">Français</a></li>
                        <li><a class="dropdown-item" href="{{ route('lang', 'en') }}">English</a></li>
                    </ul>
                </li>




                @guest
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="authDropdown" role="button" data-bs-toggle="dropdown">
                        @lang('Compte')
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="authDropdown">
                        <li><a class="dropdown-item" href="{{ route('login.form') }}">@lang('lang.Connexion')</a></li>
                        <li><a class="dropdown-item" href="{{ route('register.form') }}">@lang('lang.Inscription')</a></li>
                    </ul>
                </li>
                @else


                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
                        👤 {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">@lang('lang.Déconnexion')</button>
                            </form>
                        </li>
                    </ul>
                </li>

                @endguest
            </ul>
        </div>
    </nav>


    <div class="container mt-4">
        @yield('content')
    </div>


    <footer class="text-center py-1 mt-2 bg-primary text-white">
        &copy; {{ date('Y') }} — @lang('Maisonneuve')
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>