<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class LanguageController extends Controller
{
    /**
     * Change la langue de l'application
     */
    public function switchLanguage($locale)
    {
        // Liste des langues autorisées
        $availableLocales = ['fr', 'en'];

        // Si la langue demandée est valide, on la sauvegarde en session
        if (in_array($locale, $availableLocales)) {
            Session::put('locale', $locale);
            App::setLocale($locale);
        }

        // Redirige vers la page précédente
        return Redirect::back();
    }
}
