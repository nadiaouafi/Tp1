<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    /**
     * Exiger la connexion pour toutes les actions.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher la liste des articles.
     */
    public function index()
    {
        $articles = Article::with('user')->latest()->paginate(5);
        return view('articles.index', compact('articles'));
    }

    /**
     * Afficher le formulaire de création d’article.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Enregistrer un nouvel article.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_fr' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'content_fr' => 'required|string',
            'content_en' => 'required|string',
        ]);

        // Ajouter user_id au tableau validé
        $validated['user_id'] = Auth::id();

        // Créer l'article une seule fois
        Article::create($validated);

        return redirect()->route('articles.index')->with('success', 'Article créé avec succès !');
    }


    /**
     * Afficher un article spécifique.
     */
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    /**
     * Afficher le formulaire d’édition d’un article.
     */
    public function edit(Article $article)
    {
        if ($article->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée');
        }

        return view('articles.edit', compact('article'));
    }

    /**
     * Mettre à jour un article.
     */
    public function update(Request $request, Article $article)
    {
        if ($article->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée');
        }

        $validated = $request->validate([
            'title_fr' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'content_fr' => 'required|string',
            'content_en' => 'required|string',
        ]);

        $article->update($validated);

        return redirect()->route('articles.index')->with('success', 'Article mis à jour avec succès !');
    }

    /**
     * Supprimer un article.
     */
    public function destroy(Article $article)
    {
        if ($article->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée');
        }

        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Article supprimé avec succès !');
    }
}
