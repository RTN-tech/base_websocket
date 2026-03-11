<?php

namespace App\Observers;

use App\Models\Ptba;
use App\Models\Document;
use App\Traits\HasProjectFolders;
use Illuminate\Support\Facades\Log;

class PtbaObserver
{
    use HasProjectFolders;

    /**
     * Gère la création du dossier à la création d'un PTBA
     */
    public function created(Ptba $ptba): void
    {
        try {
            $rootFolder = $this->getOrCreateRootProjectsFolder();
            
            $this->createProjectFolder(
                $ptba->nom_ptba,
                $rootFolder->id,
                $ptba->user_id ?? 1
            );
        } catch (\Exception $e) {
            Log::error("Erreur création dossier PTBA: " . $e->getMessage());
        }
    }

    /**
     * Gère le renommage du dossier
     */
    public function updated(Ptba $ptba): void
    {
        if ($ptba->isDirty('nom_ptba')) {
            try {
                $rootFolder = $this->getOrCreateRootProjectsFolder();
                $oldNom = $ptba->getOriginal('nom_ptba');
                
                Document::where('nom', $oldNom)
                    ->where('parent_id', $rootFolder->id)
                    ->where('type', 'dossier')
                    ->update(['nom' => $ptba->nom_ptba]);
            } catch (\Exception $e) {
                Log::error("Erreur renommage dossier PTBA: " . $e->getMessage());
            }
        }
    }

    /**
     * Gère la suppression du dossier
     */
    public function deleted(Ptba $ptba): void
    {
        try {
            $rootFolder = $this->getOrCreateRootProjectsFolder();
            $this->deleteProjectFolder($ptba->nom_ptba, $rootFolder->id);
        } catch (\Exception $e) {
            Log::error("Erreur suppression dossier PTBA: " . $e->getMessage());
        }
    }
}
