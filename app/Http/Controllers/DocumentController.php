<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Appliquer le middleware auth à toutes les actions.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher la liste des documents.
     */
    public function index()
    {
        $documents = Document::latest()->paginate(10);
        return view('documents.index', compact('documents'));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        return view('documents.create');
    }

    /**
     * Enregistrer un nouveau document.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,zip|max:2048',
        ]);

        $path = $request->file('file')->store('documents', 'public');

        Document::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'filename' => $path,
        ]);

        return redirect()->route('documents.index')->with('success', 'Document ajouté avec succès !');
    }

    /**
     * Afficher un document spécifique.
     */
    public function show(Document $document)
    {
        return view('documents.show', compact('document'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Document $document)
    {
        $this->authorizeDocument($document);
        return view('documents.edit', compact('document'));
    }

    /**
     * Mettre à jour un document.
     */
    public function update(Request $request, Document $document)
    {
        $this->authorizeDocument($document);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx,zip|max:2048',
        ]);

        if ($request->hasFile('file')) {
            if (Storage::disk('public')->exists($document->filename)) {
                Storage::disk('public')->delete($document->filename);
            }
            $document->filename = $request->file('file')->store('documents', 'public');
        }

        $document->title = $validated['title'];
        $document->save();

        return redirect()->route('documents.index')->with('success', 'Document mis à jour avec succès !');
    }
    /**
     * Supprimer un document.
     */
    public function destroy(Document $document)
    {
        $this->authorizeDocument($document);
        if (Storage::disk('public')->exists($document->filename)) {
            Storage::disk('public')->delete($document->filename);
        }
        $document->delete();
        return redirect()->route('documents.index')->with('success', 'Document supprimé avec succès !');
    }
    /**
     * Vérifier l'autorisation de l'utilisateur pour modifier/supprimer le document.
     */
    private function authorizeDocument(Document $document)
    {
        if (Auth::id() !== $document->user_id) {
            abort(403, 'Action non autorisée.');
        }
    }
}
