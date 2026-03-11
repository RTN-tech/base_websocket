<?php

namespace App\Observers;

use App\Models\Ptt;
use App\Models\Document;
use App\Models\Ptba;
use App\Traits\HasProjectFolders;
use Illuminate\Support\Facades\Log;

class PttObserver
{
    use HasProjectFolders;

    private function getPttFolderName(Ptt $ptt, bool $useOriginal = false): string
    {
        if ($useOriginal) {
            return $ptt->getOriginal('nom_ptt') ?: ($ptt->getOriginal('code_ptt') ?: ($ptt->getOriginal('objectif_ptt') ? substr($ptt->getOriginal('objectif_ptt'), 0, 50) : 'Nouveau PTT'));
        }
        return $ptt->nom_ptt ?: ($ptt->code_ptt ?: ($ptt->objectif_ptt ? substr($ptt->objectif_ptt, 0, 50) : 'Nouveau PTT'));
    }

    public function created(Ptt $ptt): void
    {
        try {
            $ptba = $ptt->ptba;
            if (!$ptba) return;

            $rootFolder = $this->getOrCreateRootProjectsFolder();
            $ptbaFolder = $this->findProjectFolder($ptba->nom_ptba, $rootFolder->id);

            if (!$ptbaFolder) {
                $ptbaFolder = $this->createProjectFolder($ptba->nom_ptba, $rootFolder->id, $ptba->user_id ?? 1);
            }

            $this->createProjectFolder(
                $this->getPttFolderName($ptt),
                $ptbaFolder->id,
                $ptba->user_id ?? 1,
                $ptt->responsable_ids ?? []
            );
        } catch (\Exception $e) {
            Log::error("Erreur création dossier PTT: " . $e->getMessage());
        }
    }

    public function updated(Ptt $ptt): void
    {
        if ($ptt->isDirty(['nom_ptt', 'code_ptt', 'objectif_ptt'])) {
            try {
                $ptba = $ptt->ptba;
                if (!$ptba) return;

                $rootFolder = $this->getOrCreateRootProjectsFolder();
                $ptbaFolder = $this->findProjectFolder($ptba->nom_ptba, $rootFolder->id);

                if ($ptbaFolder) {
                    $oldNom = $this->getPttFolderName($ptt, true);
                    $newNom = $this->getPttFolderName($ptt);

                    if ($oldNom !== $newNom) {
                        Document::where('nom', $oldNom)
                            ->where('parent_id', $ptbaFolder->id)
                            ->where('type', 'dossier')
                            ->update(['nom' => $newNom]);
                    }
                }
            } catch (\Exception $e) {
                Log::error("Erreur renommage dossier PTT: " . $e->getMessage());
            }
        }
    }

    public function deleted(Ptt $ptt): void
    {
        try {
            $ptba = $ptt->ptba;
            if (!$ptba) return;

            $rootFolder = $this->getOrCreateRootProjectsFolder();
            $ptbaFolder = $this->findProjectFolder($ptba->nom_ptba, $rootFolder->id);

            if ($ptbaFolder) {
                $this->deleteProjectFolder($this->getPttFolderName($ptt), $ptbaFolder->id);
            }
        } catch (\Exception $e) {
            Log::error("Erreur suppression dossier PTT: " . $e->getMessage());
        }
    }
}
