<?php

namespace App\Console\Commands;

use App\Models\ArriveeProducteur;
use App\Models\HeureTravail;
use App\Models\Inscription;
use App\Models\Palette;
use App\Models\RegistreReception;
use App\Models\Soufrage;
use App\Models\Travail;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
//        $this->correctionHeure();
//        $this->correctionHeureSouffrage();
//        $this->correctionHeurePalette();
        $this->correctionNoLot();
        $this->correctionBnPese();


//        $this->correctionStatutEmploye();
    }


    public function correctionHeure()
    {
        $datas = ArriveeProducteur::all();

        foreach ($datas as $data) {
            $shift = HeureTravail::getHeurTravail($data->date_livraison);
            if ($shift) $data->update([
                "heure_travail_id" => $shift->id,
                "date_shift" => $shift->getHeureDebutComptabiliseToDate($data->date_livraison),
            ]);
        }

        $datas = RegistreReception::all();

        foreach ($datas as $data) {
            $shift = HeureTravail::getHeurTravail($data->date_reception);
            if ($shift) $data->update([
                "heure_travail_id" => $shift->id,
                "date_shift" => $shift->getHeureDebutComptabiliseToDate($data->date_reception),
            ]);
        }
    }

    public function correctionHeureSouffrage()
    {
        $datas = Soufrage::all();

        foreach ($datas as $data) {
            $shift = HeureTravail::getHeurTravail($data->date_heure_debut);
            if ($shift) $data->update([
                "heure_travail_id" => $shift->id,
                "date_shift" => $shift->getHeureDebutComptabiliseToDate($data->date_heure_debut),
                "date_soufrage" => $data->date_heure_debut,
            ]);
        }

    }

    public function correctionHeurePalette()
    {
        $datas = Palette::all();

        foreach ($datas as $data) {
            $shift = HeureTravail::getHeurTravail($data->date_enregistrement);
            if ($shift) $data->update([
                "heure_travail_id" => $shift->id,
                "date_shift" => $shift->getHeureDebutComptabiliseToDate($data->date_enregistrement),
//                "date_enregistrement" => $data->created_at,
            ]);
        }

    }

    public function correctionNoLot()
    {
        $registreReceptions = RegistreReception::all();

        foreach ($registreReceptions as $registre) {

            $noLot = $registre->no_lot ?? '';

            // Retirer les zéros du début
            $noLot = ltrim($noLot, '0');

            // Toujours garder max 4 caractères
            $noLot = substr($noLot, 0, 4);

            // Remettre des 0 devant si moins de 4
            $noLot = str_pad($noLot, 4, '0', STR_PAD_LEFT);

            // Mise à jour si modifié
            if ($noLot !== $registre->no_lot) {
                $registre->no_lot = $noLot;
                $registre->save();
            }
        }
    }


    public function correctionBnPese()
    {
        $registreReceptions = RegistreReception::all();

        foreach ($registreReceptions as $registre) {

            $noBn = $registre->numero_bon_pesee ?? '';

            // Retirer les zéros du début
            $noBn = ltrim($noBn, '0');

            // Toujours garder max 5 caractères
            $noBn = substr($noBn, 0, 5);

            // Remettre des 0 devant si moins de 5
            $noBn = str_pad($noBn, 5, '0', STR_PAD_LEFT);

            // Mise à jour si modifié
            if ($noBn !== $registre->numero_bon_pesee) {
                $registre->numero_bon_pesee = $noBn;
                $registre->save();
            }
        }
    }



    public function correctionStatutEmploye()
    {
//        $travails = Travail::with('inscription')->get();
//
//        foreach ($travails as $travail) {
//            if ($travail->inscription) {
//                $travail->inscription->update(['statut_employe' => 'ACTIF']);
//            }
//            else{
//                $travail->inscription->update(['statut_employe' => 'NON ACTIF']);
//
//            }
//        }
//
//        $inscriptions = Inscription::all();
//
//        foreach ($inscriptions as $inscription) {
//            if ($inscription->statut_employe !== "ACTIF" && $inscription->statut_employe !== "NON ACTIF") {
//                $inscription->update(['statut_employe' => 'NON ACTIF']);
//            }
//        }

        $travails = Travail::with('inscription')->get();
        $inscriptionIdsInTravails = [];

        foreach ($travails as $travail) {
            if ($travail->inscription) {
                $travail->inscription->update(['statut_employe' => 'ACTIF']);
                $inscriptionIdsInTravails[] = $travail->inscription->id;
            }
        }

        Inscription::whereNotIn('id', $inscriptionIdsInTravails)
            ->update(['statut_employe' => 'NON ACTIF']);

    }
}
