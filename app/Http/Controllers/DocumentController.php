<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\DocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DocumentController extends Controller
{
    protected DocumentService $documentService;

    public function __construct(DocumentService $documentService)
    {
        $this->documentService = $documentService;
        $this->middleware('auth');
    }

    // Note: getFolderContents déplacé dans GestionElectroniquedocsController
    // pour utiliser les routes web.php (session auth) au lieu de l'API

    /**
     * Récupérer l'icône du fichier selon le type MIME
     */
    private function getFileIcon($mimeType): string
    {
        if (!$mimeType) {
            return 'fa-solid fa-file';
        }

        if (str_contains($mimeType, 'pdf')) {
            return 'fa-solid fa-file-pdf';
        } elseif (str_contains($mimeType, 'word') || str_contains($mimeType, 'document')) {
            return 'fa-solid fa-file-word';
        } elseif (str_contains($mimeType, 'sheet') || str_contains($mimeType, 'excel')) {
            return 'fa-solid fa-file-excel';
        } elseif (str_contains($mimeType, 'presentation') || str_contains($mimeType, 'powerpoint')) {
            return 'fa-solid fa-file-powerpoint';
        } elseif (str_contains($mimeType, 'image')) {
            return 'fa-solid fa-file-image';
        } elseif (str_contains($mimeType, 'audio')) {
            return 'fa-solid fa-file-audio';
        } elseif (str_contains($mimeType, 'video')) {
            return 'fa-solid fa-file-video';
        } elseif (str_contains($mimeType, 'compressed') || str_contains($mimeType, 'zip')) {
            return 'fa-solid fa-file-zipper';
        }

        return 'fa-solid fa-file';
    }

    /**
     * Lister les documents d'un dossier spécifique ou racine
     * GET /gestion-documents
     */
    public function index(Request $request)
    {
        try {
            $dossierId = $request->input('parent_id');
            $recherche = $request->input('search');
            $perPage = 21;

            // Récupérer les documents
            $documents = $this->documentService->listerContenu($dossierId, $recherche, Auth::user(), $perPage);

            // Récupérer le chemin pour le breadcrumb
            $chemin = $dossierId ? $this->documentService->cheminDossier($dossierId) : [];

            // Formatter les documents pour Inertia
            $documentsList = $documents->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'nom' => $doc->nom,
                    'type' => $doc->type,
                    'description' => $doc->description,
                    'mime_type' => $doc->mime_type,
                    'taille' => $doc->taille,
                    'taille_formatee' => $doc->obtenirTailleFormatee(),
                    'url' => route('gestion.documents.download', $doc->id),
                    'view_url' => route('gestion.documents.view', $doc->id),
                    'is_archive' => (bool)$doc->is_archive,
                    'createur_nom' => $doc->createur->nom ?? 'Utilisateur supprimé',
                    'created_at' => $doc->created_at->format('d/m/Y H:i'),
                    'is_mine' => $doc->cree_par_id === Auth::id(),
                ];
            });

            $cheminFormatted = collect($chemin)->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'nom' => $doc->nom,
                ];
            })->toArray();

            return Inertia::render('Auth/GestionElectroniqueDocs/Index', [
                'documents' => [
                    'data' => $documentsList,
                    'links' => $documents->getUrlRange(1, $documents->lastPage()),
                    'meta' => [
                        'total' => $documents->total(),
                        'per_page' => $documents->perPage(),
                        'current_page' => $documents->currentPage(),
                        'last_page' => $documents->lastPage(),
                    ]
                ],
                'chemin' => $cheminFormatted,
                'dossierId' => $dossierId,
                'recherche' => $recherche,
            ]);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Créer un dossier
     * POST /gestion-documents/folder
     */
    public function createFolder(Request $request)
    {
        try {
            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'description' => 'nullable|string|max:500',
                'parent_id' => 'nullable|integer|exists:documents,id',
                'est_public' => 'nullable|boolean',
            ]);

            // Vérifier l'accès au dossier parent
            if ($validated['parent_id'] ?? null) {
                $parent = Document::find($validated['parent_id']);
                if (!$parent || !$parent->peutEtreAccede(Auth::user())) {
                    return back()->with('error', 'Dossier parent inaccessible');
                }
            }

            $dossier = $this->documentService->createDossier($validated, Auth::user());

            return back()->with('success', 'Dossier créé avec succès');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Uploader des fichiers
     * POST /gestion-documents/upload
     */
    public function upload(Request $request)
    {
        try {
            $validated = $request->validate([
                'fichiers' => 'required|array|min:1',
                'fichiers.*' => 'required|file|max:102400',
                'parent_id' => 'nullable|integer|exists:documents,id',
                'est_public' => 'nullable|boolean',
            ]);

            // Vérifier l'accès au dossier parent
            if ($validated['parent_id'] ?? null) {
                $parent = Document::find($validated['parent_id']);
                if (!$parent || !$parent->peutEtreAccede(Auth::user()) || !$parent->estDossier()) {
                    return back()->with('error', 'Dossier parent invalide ou inaccessible');
                }
            }

            $fichiersCrees = $this->documentService->uploadFichiers($validated, Auth::user());

            return back()->with('success', count($fichiersCrees) . ' fichier(s) uploadé(s) avec succès');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Afficher les détails d'un document
     * GET /gestion-documents/{id}/show
     */
    public function show(Document $document)
    {
        try {
            // Vérifier l'accès
            if (!$document->peutEtreAccede(Auth::user())) {
                return back()->with('error', 'Accès refusé à ce document');
            }

            $chemin = $document->obtenirChemin();
            $cheminFormatted = collect($chemin)->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'nom' => $doc->nom,
                ];
            })->toArray();

            $documentData = [
                'id' => $document->id,
                'nom' => $document->nom,
                'type' => $document->type,
                'description' => $document->description,
                'mime_type' => $document->mime_type,
                'taille' => $document->taille,
                'taille_formatee' => $document->obtenirTailleFormatee(),
                'url' => route('gestion.documents.download', $document->id),
                'view_url' => route('gestion.documents.view', $document->id),
                'is_archive' => (bool)$document->is_archive,
                'est_public' => $document->est_public,
                'createur_nom' => $document->createur->nom ?? 'Utilisateur supprimé',
                'created_at' => $document->created_at->format('d/m/Y H:i'),
                'is_mine' => $document->cree_par_id === Auth::id(),
                'enfants' => $document->estDossier() ? $document->enfants->count() : null,
            ];

            return Inertia::render('Documents/Show', [
                'document' => $documentData,
                'chemin' => $cheminFormatted,
            ]);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Télécharger un fichier ou un dossier (en ZIP)
     * GET /gestion-documents/{id}/download
     */
    public function download(Document $document)
    {
        try {
            if (!$document->peutEtreAccede(Auth::user())) {
                return back()->with('error', 'Accès refusé');
            }

            if ($document->estDossier()) {
                $zipPath = $this->documentService->downloadFolderAsZip($document, Auth::user());
                return response()->download($zipPath, $document->nom . '.zip')->deleteFileAfterSend(true);
            }

            $filePath = $this->documentService->telechargerFichier($document, Auth::user());
            
            // Utiliser le nom personnalisé, en s'assurant de garder l'extension pour les fichiers
            $extension = pathinfo($document->nom_original, PATHINFO_EXTENSION);
            $nomTelechargement = $document->nom;
            if ($extension && !str_ends_with(strtolower($nomTelechargement), '.' . strtolower($extension))) {
                $nomTelechargement .= '.' . $extension;
            }

            return response()->download($filePath, $nomTelechargement);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Renommer un document
     * PATCH /gestion-documents/{id}/rename
     */
    public function rename(Request $request, Document $document)
    {
        try {
            // Vérifier l'accès
            if ($document->cree_par_id !== Auth::id()) {
                return back()->with('error', 'Accès refusé');
            }

            $validated = $request->validate([
                'nom' => 'required|string|max:255',
            ]);

            $this->documentService->renommerDocument($document, $validated['nom'], Auth::user());

            return back()->with('success', 'Document renommé avec succès');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Déplacer un document
     * PATCH /gestion-documents/{id}/move
     */
    public function move(Request $request, Document $document)
    {
        try {
            // Vérifier l'accès
            if ($document->cree_par_id !== Auth::id()) {
                return back()->with('error', 'Accès refusé');
            }

            $validated = $request->validate([
                'parent_id' => 'nullable|integer|exists:documents,id',
            ]);

            $this->documentService->deplacerDocument($document, $validated['parent_id'] ?? null, Auth::user());

            return back()->with('success', 'Document déplacé avec succès');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Rechercher des documents
     * GET /gestion-documents/search
     */
    public function search(Request $request)
    {
        try {
            $query = $request->input('q');
            $perPage = 21;

            if (!$query || strlen($query) < 2) {
                return back()->with('error', 'Requête de recherche invalide (min 2 caractères)');
            }

            $resultats = $this->documentService->rechercher($query, Auth::user(), $perPage);

            $documentsList = $resultats->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'nom' => $doc->nom,
                    'type' => $doc->type,
                    'description' => $doc->description,
                    'taille_formatee' => $doc->obtenirTailleFormatee(),
                    'created_at' => $doc->created_at->format('d/m/Y H:i'),
                ];
            });

            return Inertia::render('Documents/Search', [
                'resultats' => $documentsList,
                'query' => $query,
                'total' => $resultats->total(),
            ]);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Supprimer un document
     * DELETE /gestion-documents/{id}
     */
    public function destroy(Document $document)
    {
        try {
            // Vérifier l'accès
            if ($document->cree_par_id !== Auth::id()) {
                return back()->with('error', 'Accès refusé');
            }

            $this->documentService->supprimerDocument($document, Auth::user());

            return back()->with('success', 'Document supprimé avec succès');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
