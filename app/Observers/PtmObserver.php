<?php

namespace App\Observers;

use App\Models\Ptm;
use App\Models\Document;
use App\Models\Ptt;
use App\Traits\HasProjectFolders;
use Illuminate\Support\Facades\Log;

class PtmObserver
{
    use HasProjectFolders;

    private function getPttFolderName(Ptt $ptt): string
    {
        return $ptt->nom_ptt ?: ($ptt->code_ptt ?: ($ptt->objectif_ptt ? substr($ptt->objectif_ptt, 0, 50) : 'Nouveau PTT'));
    }

    public function created(Ptm $ptm): void
    {
        try {
            $ptt = $ptm->ptt;
            if (!$ptt) return;

            $ptba = $ptt->ptba;
            if (!$ptba) return;

            $rootFolder = $this->getOrCreateRootProjectsFolder();
            $ptbaFolder = $this->findProjectFolder($ptba->nom_ptba, $rootFolder->id);
            if (!$ptbaFolder) return;

            $pttFolder = $this->findProjectFolder($this->getPttFolderName($ptt), $ptbaFolder->id);
            if (!$pttFolder) return;

            $this->createProjectFolder(
                $ptm->titre_ptm,
                $pttFolder->id,
                $ptba->user_id ?? 1,
                $ptm->responsable_ptm_id ?? []
            );
        } catch (\Exception $e) {
            Log::error("Erreur création dossier PTM: " . $e->getMessage());
        }
    }

    public function updated(Ptm $ptm): void
    {
        if ($ptm->isDirty('titre_ptm')) {
            try {
                $ptt = $ptm->ptt;
                if (!$ptt) return;

                $ptba = $ptt->ptba;
                if (!$ptba) return;

                $rootFolder = $this->getOrCreateRootProjectsFolder();
                $ptbaFolder = $this->findProjectFolder($ptba->nom_ptba, $rootFolder->id);
                if (!$ptbaFolder) return;

                $pttFolder = $this->findProjectFolder($this->getPttFolderName($ptt), $ptbaFolder->id);
                if ($pttFolder) {
                    Document::where('nom', $ptm->getOriginal('titre_ptm'))
                        ->where('parent_id', $pttFolder->id)
                        ->where('type', 'dossier')
                        ->update(['nom' => $ptm->titre_ptm]);
                }
            } catch (\Exception $e) {
                Log::error("Erreur renommage dossier PTM: " . $e->getMessage());
            }
        }
    }

    public function deleted(Ptm $ptm): void
    {
        try {
            $ptt = $ptm->ptt;
            if (!$ptt) return;

            $ptba = $ptt->ptba;
            if (!$ptba) return;

            $rootFolder = $this->getOrCreateRootProjectsFolder();
            $ptbaFolder = $this->findProjectFolder($ptba->nom_ptba, $rootFolder->id);
            if (!$ptbaFolder) return;

            $pttFolder = $this->findProjectFolder($this->getPttFolderName($ptt), $ptbaFolder->id);
            if ($pttFolder) {
                $this->deleteProjectFolder($ptm->titre_ptm, $pttFolder->id);
            }
        } catch (\Exception $e) {
            Log::error("Erreur suppression dossier PTM: " . $e->getMessage());
        }
    }
}
