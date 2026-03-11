<?php

namespace App\Traits;

use App\Models\Document;
use App\Models\DocumentShare;
use Illuminate\Support\Facades\Auth;

trait HasProjectFolders
{
    /**
     * Récupère ou crée le dossier racine "PROJETS"
     */
    protected function getOrCreateRootProjectsFolder(): Document
    {
        $folder = Document::where('nom', 'PROJETS')
            ->whereNull('parent_id')
            ->where('type', 'dossier')
            ->first();

        if (!$folder) {
            $folder = Document::create([
                'nom' => 'PROJETS',
                'type' => 'dossier',
                'description' => 'Dossier racine pour tous les projets',
                'cree_par_id' => Auth::id() ?? 1, // Fallback vers ID 1 si non authentifié (seeding/console)
            ]);
        }

        return $folder;
    }

    /**
     * Trouve un dossier spécifique dans la hiérarchie
     */
    protected function findProjectFolder(string $nom, ?int $parentId): ?Document
    {
        return Document::where('nom', $nom)
            ->where('parent_id', $parentId)
            ->where('type', 'dossier')
            ->first();
    }

    /**
     * Crée un dossier de projet et gère les partages automatiques
     */
    protected function createProjectFolder(string $nom, ?int $parentId, int $userId, array $responsableIds = []): Document
    {
        // Création du dossier
        $folder = Document::create([
            'nom' => $nom,
            'parent_id' => $parentId,
            'cree_par_id' => $userId,
            'type' => 'dossier',
        ]);

        // Partage automatique avec les responsables si spécifiés
        if (!empty($responsableIds)) {
            foreach ($responsableIds as $respId) {
                if ($respId == $userId) continue;

                DocumentShare::updateOrCreate(
                    [
                        'document_id' => $folder->id,
                        'user_id' => $respId,
                    ],
                    [
                        'permissions' => ['voir', 'telecharger', 'renommer', 'partager', 'deplacer', 'copier_coller', 'supprimer', 'archiver'],
                        'shared_by_id' => $userId,
                        'accepted_at' => now(),
                    ]
                );
            }
        }

        return $folder;
    }

    /**
     * Supprime un dossier et tout son contenu
     */
    protected function deleteProjectFolder(string $nom, ?int $parentId): void
    {
        $folder = $this->findProjectFolder($nom, $parentId);
        if ($folder) {
            // Suppression récursive simple (le modèle Document gère peut-être le soft delete)
            $folder->delete();
        }
    }
}
