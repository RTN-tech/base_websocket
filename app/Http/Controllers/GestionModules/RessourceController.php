<?php

namespace App\Http\Controllers\GestionModules;

use App\Http\Controllers\Controller;
use App\Models\GestionModules\Lecon;
use App\Models\GestionModules\Parcour;
use App\Models\GestionModules\Ressource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class RessourceController extends Controller
{

    public function index(Request $request)
    {
        $query = Ressource::with('lecon');

        // Recherche
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            });
        }

        // Pagination
        $ressources = $query->orderBy('ordre', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->through(function ($ressource) {
                return [
                    'id' => $ressource->id,
                    'name' => $ressource->nom ?? 'Sans nom',
                    'type' => strtoupper($ressource->type),
                    'size' => $this->formatFileSize($ressource->taille),
                    'lecon' => $ressource->lecon ? $ressource->lecon->titre : 'N/A',
                    'lecon_id' => $ressource->lecon_id,
                    'ordre' => $ressource->ordre,
                    'url' => $ressource->url,
                    'contenu' => $ressource->contenu,
                    'mime_type' => $ressource->mime_type,
                    'created_at' => $ressource->created_at?->format('d/m/Y H:i'),
                    'updated_at' => $ressource->updated_at?->format('d/m/Y H:i'),
                ];
            });

        // Charger toutes les leçons pour le select
        $lecons = Lecon::orderBy('titre')->get(['id', 'titre']);

        return Inertia::render('Auth/PlatformeMains/GestionRessources/Index', [
            'ressources' => $ressources,
            'lecons' => $lecons,
            'filters' => $request->only(['search'])
        ]);
    }

    public function create(Request $request)
    {
        $lecons = Lecon::orderBy('titre')->get(['id', 'titre']);
        $selectedLeconId = $request->query('lecon_id');

        return Inertia::render('Auth/PlatformeMains/GestionRessources/Create', [
            'lecons' => $lecons,
            'selectedLeconId' => $selectedLeconId ? (int) $selectedLeconId : null
        ]);
    }

    public function show($id)
    {
        $ressource = Ressource::with(['lecon'])->findOrFail($id);

        \Log::info('Ressource Debug (ID: ' . $id . '):', $ressource->toArray());

        return Inertia::render('Auth/PlatformeMains/GestionRessources/Show', [
            'ressource' => $ressource
        ]);
    }

    public function edit($id)
    {
        $currentRessource = Ressource::findOrFail($id);
        $lecons = Lecon::orderBy('titre')->get(['id', 'titre']);

        // Charger toutes les ressources de la même leçon
        $ressources = Ressource::where('lecon_id', $currentRessource->lecon_id)
            ->orderBy('ordre')
            ->get()
            ->map(function ($ressource) {
                return [
                    'id' => $ressource->id,
                    'nom' => $ressource->nom,
                    'lecon_id' => $ressource->lecon_id,
                    'type' => $ressource->type,
                    'ordre' => $ressource->ordre,
                    'contenu' => $ressource->contenu,
                    'url' => $ressource->url,
                ];
            });

        return Inertia::render('Auth/PlatformeMains/GestionRessources/Edit', [
            'ressources' => $ressources,
            'lecon_id' => $currentRessource->lecon_id,
            'lecons' => $lecons
        ]);
    }

    /**
     * Formater la taille du fichier
     */
    private function formatFileSize($bytes)
    {
        if (!$bytes || $bytes == 0)
            return '—';

        $units = ['B', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes) / log(1024));

        return round($bytes / pow(1024, $i), 2) . ' ' . $units[$i];
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'resources' => 'required|array',
            'resources.*.lecon_id' => 'required|exists:lecons,id',
            'resources.*.type' => 'required|in:video,image,audio,document,lien,texte,autre',
            'resources.*.nom' => 'required|string|max:255',
            'resources.*.files' => 'nullable|array',
            'resources.*.files.*' => 'nullable|file|max:51200', // Max 50MB par fichier
            'resources.*.url' => 'nullable', // Accepter string (url) ou null
            'resources.*.contenu' => 'nullable|string',
            'resources.*.ordre' => 'nullable|integer|min:1',
        ]);

        foreach ($validated['resources'] as $resData) {
            $baseData = [
                'lecon_id' => $resData['lecon_id'],
                'type' => $resData['type'],
                'ordre' => $resData['ordre'] ?? 1,
            ];

            // Cas avec fichiers multiples (Video, Audio, Doc, Image, Autre)
            if (isset($resData['files']) && is_array($resData['files']) && count($resData['files']) > 0) {
                foreach ($resData['files'] as $index => $file) {
                    $itemData = $baseData;
                    // Nom: Si plusieurs fichiers, on incrémente le nom ou on utilise le nom du fichier?
                    // On garde le nom saisi par l'utilisateur + suffixe si multiple
                    $itemData['nom'] = count($resData['files']) > 1
                        ? $resData['nom'] . ' (' . ($index + 1) . ')'
                        : $resData['nom'];

                    // Upload
                    $path = $file->store('ressources_pedagogiques', 'public');
                    $itemData['url'] = Storage::disk('public')->url($path);
                    $itemData['taille'] = $file->getSize();
                    $itemData['mime_type'] = $file->getMimeType();
                    $itemData['hash'] = md5_file($file->getRealPath());

                    Ressource::create($itemData);
                }
            }
            // Cas sans fichiers (Lien, Texte) ou Upload vide (erreur potentielle à gérer front)
            else {
                $itemData = $baseData;
                $itemData['nom'] = $resData['nom'];

                if ($resData['type'] === 'lien') {
                    $itemData['url'] = $resData['url'];
                } elseif ($resData['type'] === 'texte') {
                    $itemData['contenu'] = $resData['contenu'];
                }

                Ressource::create($itemData);
            }
        }

        return Redirect::route('gestion.plateforme.ressources.index')->with('success', 'Ressource(s) ajoutée(s) avec succès.');
    }

    public function updateMultiple(Request $request)
    {
        $validated = $request->validate([
            'lecon_id' => 'required|exists:lecons,id',
            'resources' => 'required|array',
            'resources.*.id' => 'nullable|exists:ressources,id', // Nullable for new items
            'resources.*.type' => 'required|in:video,image,audio,document,lien,texte,autre',
            'resources.*.nom' => 'required|string|max:255',
            'resources.*.file' => 'nullable|file|max:51200', // For replacements/new
            'resources.*.url' => 'nullable',
            'resources.*.contenu' => 'nullable|string',
            'resources.*.ordre' => 'nullable|integer',
        ]);

        $leconId = $validated['lecon_id'];

        // IDs present in the request (existing ones)
        $incomingIds = collect($validated['resources'])
            ->pluck('id')
            ->filter()
            ->toArray();

        // 1. Delete resources belonging to this lesson but NOT in the incoming list
        Ressource::where('lecon_id', $leconId)
            ->whereNotIn('id', $incomingIds)
            ->get()
            ->each(function ($res) {
                // Delete physical file if applicable
                if (in_array($res->type, ['video', 'audio', 'image', 'document', 'autre']) && $res->url) {
                    $path = ltrim(parse_url($res->url, PHP_URL_PATH), '/');
                    if (str_starts_with($path, 'storage/')) {
                        $path = substr($path, 8);
                    }
                    if (Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                    }
                }
                $res->delete();
            });

        // 2. Loop through resources to update or create
        foreach ($validated['resources'] as $resData) {
            if (isset($resData['id'])) {
                $ressource = Ressource::findOrFail($resData['id']);
                // Ensure it still belongs to the lesson (security check)
                if ($ressource->lecon_id != $leconId) {
                    $ressource->lecon_id = $leconId; // Or throw error? Allow moving? Let's allow enforcing.
                }
            } else {
                $ressource = new Ressource();
                $ressource->lecon_id = $leconId;
            }

            $ressource->nom = $resData['nom'];
            $ressource->type = $resData['type'];
            $ressource->ordre = $resData['ordre'] ?? 1;

            // Content/File Logic
            if ($ressource->type === 'texte') {
                $ressource->contenu = $resData['contenu'] ?? $ressource->contenu;
                // If switching to text, maybe clear url? 
                // $ressource->url = null; // Optional cleanup
            } elseif ($ressource->type === 'lien') {
                $ressource->url = $resData['url'] ?? $ressource->url;
                $ressource->contenu = null;
            } else {
                // File types
                $ressource->contenu = null;

                // If a new file is uploaded
                if (isset($resData['file']) && $resData['file'] instanceof \Illuminate\Http\UploadedFile) {
                    // Delete old file if exists
                    if ($ressource->url) {
                        $oldPath = ltrim(parse_url($ressource->url, PHP_URL_PATH), '/');
                        if (str_starts_with($oldPath, 'storage/')) {
                            $oldPath = substr($oldPath, 8);
                        }
                        if (Storage::disk('public')->exists($oldPath)) {
                            Storage::disk('public')->delete($oldPath);
                        }
                    }

                    $file = $resData['file'];
                    $path = $file->store('ressources_pedagogiques', 'public');
                    $ressource->url = Storage::disk('public')->url($path);
                    $ressource->taille = $file->getSize();
                    $ressource->mime_type = $file->getMimeType();
                    $ressource->hash = md5_file($file->getRealPath());
                }
            }
            $ressource->save();
        }

        return Redirect::route('gestion.plateforme.ressources.index')->with('success', 'Ressources mises à jour avec succès.');
    }

    public function update(Request $request, $id)
    {
        $ressource = Ressource::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'lecon_id' => 'required|exists:lecons,id',
            'ordre' => 'nullable|integer',
            'file' => 'nullable|file|max:51200', // Pour remplacement
            'url' => 'nullable',
            'contenu' => 'nullable|string',
        ]);

        // Mise à jour basique
        $ressource->nom = $validated['nom'];
        $ressource->lecon_id = $validated['lecon_id'];
        if (isset($validated['ordre']))
            $ressource->ordre = $validated['ordre'];

        // Gestion selon le type pour le contenu spécifique
        if ($ressource->type === 'texte') {
            $ressource->contenu = $validated['contenu'] ?? $ressource->contenu;
        } elseif ($ressource->type === 'lien') {
            $ressource->url = $validated['url'] ?? $ressource->url;
        } else {
            // Types fichiers : Gestion remplacement
            if ($request->hasFile('file')) {
                // Supprimer l'ancien fichier s'il existe
                if ($ressource->url) {
                    $oldPath = ltrim(parse_url($ressource->url, PHP_URL_PATH), '/');
                    if (str_starts_with($oldPath, 'storage/')) {
                        $oldPath = substr($oldPath, 8);
                    }
                    if (Storage::disk('public')->exists($oldPath)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }

                $file = $request->file('file');
                $path = $file->store('ressources_pedagogiques', 'public');
                $ressource->url = Storage::disk('public')->url($path);
                $ressource->taille = $file->getSize();
                $ressource->mime_type = $file->getMimeType();
                $ressource->hash = md5_file($file->getRealPath());
            }
        }

        $ressource->save();

        return Redirect::route('gestion.plateforme.ressources.index')->with('success', 'Ressource mise à jour.');
    }

    public function destroy($id)
    {
        $ressource = Ressource::findOrFail($id);

        // Suppression du fichier physique si c'est un fichier uploadé
        // On vérifie si c'est un type fichier et si l'URL est locale
        $isFileType = in_array($ressource->type, ['video', 'audio', 'image', 'document', 'autre']);
        if ($isFileType && $ressource->url) {
            $path = ltrim(parse_url($ressource->url, PHP_URL_PATH), '/');
            if (str_starts_with($path, 'storage/')) {
                $path = substr($path, 8);
            }
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $ressource->delete(); // Soft delete selon le modèle, ou forceDelete si on veut tout nettoyer

        return Redirect::back()->with('success', 'Ressource supprimée.');
    }

    /**
     * Sert un fichier de ressource de manière sécurisée et robuste.
     * Utilise response()->file() pour garantir un flux binaire intact.
     */
    public function stream($id)
    {
        try {
            $ressource = Ressource::findOrFail($id);

            if (!$ressource->url) {
                return abort(404, 'Ressource sans URL');
            }

                    // Nettoyage de l'URL pour obtenir le chemin relatif au disque 'public'
                    $urlPath = $ressource->url;
                    
                    // Extraction robuste du chemin après 'storage/'
                    if (preg_match('/storage\/(.*)$/', $urlPath, $matches)) {
                        $path = $matches[1];
                    } else {
                        // Fallback si 'storage/' n'est pas dans l'URL (ex: chemin relatif direct)
                        $path = ltrim(parse_url($urlPath, PHP_URL_PATH), '/');
                        if (str_starts_with($path, 'storage/')) {
                            $path = substr($path, 8);
                        }
                    }
                    
                    $path = ltrim($path, '/');
            
                    if (!Storage::disk('public')->exists($path)) {
                        \Log::error("RessourceController::stream - Fichier introuvable sur le disque public. Path calculé: " . $path . " | URL d'origine: " . $ressource->url);
                        return abort(404, 'Fichier introuvable');
                    }
            
                    $absolutePath = Storage::disk('public')->path($path);
                    
                    // Détermination du type MIME
                    $mimeType = $ressource->mime_type;
                    if (!$mimeType || !str_contains($mimeType, '/')) {
                        $mimeType = Storage::disk('public')->mimeType($path);
                    }
                    
                    // Forçage pour les PDF si l'extension ou le type le suggère
                    if (strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION)) === 'pdf') {
                        $mimeType = 'application/pdf';
                    }
            
                    $headers = [
                        'Content-Type' => $mimeType,
                        'Content-Disposition' => 'inline; filename="' . str_replace('"', "'", $ressource->nom) . '"',
                        'Cache-Control' => 'no-cache, no-store, must-revalidate',
                        'Pragma' => 'no-cache',
                        'Expires' => '0',
                        // On ne met pas Access-Control-Allow-Origin: * car on utilise fetch avec credentials (cookies)
                    ];
            return response()->file($absolutePath, $headers);
        } catch (\Exception $e) {
            \Log::error("RessourceController::stream - Erreur: " . $e->getMessage());
            return abort(500, 'Erreur lors du flux de la ressource');
        }
    }
}
