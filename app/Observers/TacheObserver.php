<?php

namespace App\Observers;

use App\Models\Tache;
use App\Models\Document;
use App\Models\Ptm;
use App\Models\Ptt;
use App\Traits\HasProjectFolders;
use Illuminate\Support\Facades\Log;

class TacheObserver
{
    use HasProjectFolders;

    private function getPttFolderName(Ptt $ptt): string
    {
        return $ptt->nom_ptt ?: ($ptt->code_ptt ?: ($ptt->objectif_ptt ? substr($ptt->objectif_ptt, 0, 50) : 'Nouveau PTT'));
    }

    public function created(Tache $tache): void
    {
        try {
            $ptm = $tache->ptm;
            if (!$ptm) return;

            $ptt = $ptm->ptt;
            if (!$ptt) return;

            $ptba = $ptt->ptba;
            if (!$ptba) return;

            $rootFolder = $this->getOrCreateRootProjectsFolder();
            $ptbaFolder = $this->findProjectFolder($ptba->nom_ptba, $rootFolder->id);
            if (!$ptbaFolder) return;

            $pttFolder = $this->findProjectFolder($this->getPttFolderName($ptt), $ptbaFolder->id);
            if (!$pttFolder) return;

            $ptmFolder = $this->findProjectFolder($ptm->titre_ptm, $pttFolder->id);
            if (!$ptmFolder) return;

            $this->createProjectFolder(
                $tache->titre_tache,
                $ptmFolder->id,
                $ptba->user_id ?? 1,
                $tache->responsable_taches ?? []
            );
        } catch (\Exception $e) {
            Log::error("Erreur création dossier Tâche: " . $e->getMessage());
        }
    }

    public function updated(Tache $tache): void
    {
        if ($tache->isDirty('titre_tache')) {
            try {
                $ptm = $tache->ptm;
                if (!$ptm) return;

                $ptt = $ptm->ptt;
                if (!$ptt) return;

                $ptba = $ptt->ptba;
                if (!$ptba) return;

                $rootFolder = $this->getOrCreateRootProjectsFolder();
                $ptbaFolder = $this->findProjectFolder($ptba->nom_ptba, $rootFolder->id);
                if (!$ptbaFolder) return;

                $pttFolder = $this->findProjectFolder($this->getPttFolderName($ptt), $ptbaFolder->id);
                if (!$pttFolder) return;

                $ptmFolder = $this->findProjectFolder($ptm->titre_ptm, $pttFolder->id);
                if ($ptmFolder) {
                    Document::where('nom', $tache->getOriginal('titre_tache'))
                        ->where('parent_id', $ptmFolder->id)
                        ->where('type', 'dossier')
                        ->update(['nom' => $tache->titre_tache]);
                }
            } catch (\Exception $e) {
                Log::error("Erreur renommage dossier Tâche: " . $e->getMessage());
            }
        }
    }

    public function deleted(Tache $tache): void
    {
        try {
            $ptm = $tache->ptm;
            if (!$ptm) return;

            $ptt = $ptm->ptt;
            if (!$ptt) return;

            $ptba = $ptt->ptba;
            if (!$ptba) return;

            $rootFolder = $this->getOrCreateRootProjectsFolder();
            $ptbaFolder = $this->findProjectFolder($ptba->nom_ptba, $rootFolder->id);
            if (!$ptbaFolder) return;

            $pttFolder = $this->findProjectFolder($this->getPttFolderName($ptt), $ptbaFolder->id);
            if (!$pttFolder) return;

            $ptmFolder = $this->findProjectFolder($ptm->titre_ptm, $pttFolder->id);
            if ($ptmFolder) {
                $this->deleteProjectFolder($tache->titre_tache, $ptmFolder->id);
            }
        } catch (\Exception $e) {
            Log::error("Erreur suppression dossier Tâche: " . $e->getMessage());
        }
    }
}
