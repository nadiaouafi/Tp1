<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class ForumController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // forum accessible seulement aux étudiants connectés
    }

    /**
     * Afficher tous les articles du forum.
     */
    public function index()
    {
        $articles = Article::with('user')->latest()->paginate(10);
        return view('forum.index', compact('articles'));
    }

    /**
     * Formulaire de création d’un article.
     */
    public function create()
    {
        return view('forum.create');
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

        $validated['user_id'] = Auth::id();

        Article::create($validated);

        return redirect()->route('forum.index')->with('success', 'Article ajouté avec succès !');
    }

    /**
     * Afficher un article individuel.
     */
    public function show(Article $article)
    {
        return view('forum.show', compact('article'));
    }

    /**
     * Formulaire d’édition d’un article (auteur seulement).
     */
    public function edit(Article $article)
    {
        if ($article->user_id !== Auth::id()) {
            abort(403, 'Vous ne pouvez modifier que vos propres articles.');
        }

        return view('forum.edit', compact('article'));
    }

    /**
     * Mettre à jour un article.
     */
    public function update(Request $request, Article $article)
    {
        if ($article->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }

        $validated = $request->validate([
            'title_fr' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'content_fr' => 'required|string',
            'content_en' => 'required|string',
        ]);

        $article->update($validated);

        return redirect()->route('forum.index')->with('success', 'Article mis à jour avec succès !');
    }

    /**
     * Supprimer un article (auteur seulement).
     */
    public function destroy(Article $article)
    {
        if ($article->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }

        $article->delete();

        return redirect()->route('forum.index')->with('success', 'Article supprimé avec succès !');
    }
}
