<?php

namespace App\Console\Commands;

use App\Models\ArriveeProducteur;
use App\Models\HeureTravail;
use App\Models\Inscription;
use App\Models\Palette;
use App\Models\RegistreReception;
use App\Models\Soufrage;
use App\Models\Travail;
use App\Models\TravailHistorique;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RectificationHeure extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:correction';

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
        //$this->rectifierDatesComptabiliser();
        $this->correction20_11_2025_antsasany();
    }


    private function correctionHeure()
    {
        \Illuminate\Support\Facades\DB::transaction(function () {
            // Récupérer tous les travaux
            $travails = Travail::with('historiqueCheck', 'inscription')->where('campagne_id', 4)->get();

            foreach ($travails as $travail) {
                $inscription = $travail->inscription; // lien vers la table inscriptions
                if (!$inscription) continue;

                $defaultHeureTravailId = $inscription->heure_travail_id;
                $date = Carbon::parse($travail->created_at)->format("Y-m-d");

                // Déterminer le nouveau heure_travail_id
                if ($defaultHeureTravailId == 1) {
                    $travail->heure_travail_id = 1;
                    $travail->heure_debut_comptabiliser = Carbon::parse($date)->setTime(6, 0, 0);
                    $travail->heure_fin_comptabiliser = Carbon::parse($date)->setTime(18, 0, 0);
                    $travail->date_heure_entree = Carbon::parse($date)->setTime(6, 0, 0);
                    $travail->date_heure_sortie = Carbon::parse($date)->setTime(18, 0, 0);
                } elseif ($defaultHeureTravailId == 2) {
                    $travail->heure_travail_id = 2;
                    $travail->heure_debut_comptabiliser = Carbon::parse($date)->setTime(18, 0, 0);
                    $travail->heure_fin_comptabiliser = Carbon::parse($date)->addDays()->setTime(6, 0, 0);
                    $travail->date_heure_entree = Carbon::parse($date)->setTime(18, 0, 0);
                    $travail->date_heure_sortie = Carbon::parse($date)->addDays()->setTime(6, 0, 0);
                }

                $travail->save();

//                // Créer historiques si non existants
//                $historiquesExistants = $travail->historiques->pluck('type_check')->toArray();
//
//                if (!in_array('ENTRER', $historiquesExistants)) {
//                    TravailHistorique::create([
//                        'travail_id' => $travail->id,
//                        'date_heure_check' => $travail->date_heure_entre,
//                        'type_check' => 'ENTRER',
//                        'created_at' => now(),
//                        'updated_at' => now(),
//                    ]);
//                }
//
//                if (!in_array('SORTIE', $historiquesExistants)) {
//                    TravailHistorique::create([
//                        'travail_id' => $travail->id,
//                        'date_heure_check' => $travail->date_heure_sortie,
//                        'type_check' => 'SORTIE',
//                        'created_at' => now(),
//                        'updated_at' => now(),
//                    ]);
//                }
            }
        });

        $this->info('Correction des heures terminée avec succès !');
    }

    private function rectifierDatesComptabiliser()
    {
        \Illuminate\Support\Facades\DB::transaction(function () {
            // Récupérer tous les travaux
            $travails = Travail::all();

            foreach ($travails as $travail) {
                // On saute si les champs sont vides
                if (!$travail->date_heure_entree || !$travail->date_heure_sortie) {
                    continue;
                }

                // Heure actuelle de début et fin comptabiliser
                $heureDebut = Carbon::parse($travail->heure_debut_comptabiliser)->format('H:i:s');
                $heureFin = Carbon::parse($travail->heure_fin_comptabiliser)->format('H:i:s');

                // Nouvelle date + heure
                $travail->heure_debut_comptabiliser = Carbon::parse($travail->date_heure_entree)
                    ->setTimeFromTimeString($heureDebut);

                $travail->heure_fin_comptabiliser = Carbon::parse($travail->date_heure_sortie)
                    ->setTimeFromTimeString($heureFin);

                $travail->save();
            }
        });

        $this->info('Rectification des dates comptabiliser terminée avec succès !');
    }

    private function rectifierfonctionsComptabiliser()
    {
        \Illuminate\Support\Facades\DB::transaction(function () {

            // Récupérer tous les travaux
            $travails = Travail::all();

            foreach ($travails as $travail) {

                // 1️⃣ Rectification du fonctions_id
                $inscription = Inscription::where('user_id', $travail->user_id)->first();

                if ($inscription && $inscription->fonctions_id !== $travail->fonctions_id) {
                    $travail->fonctions_id = $inscription->fonctions_id;
                }

                // 2️⃣ On saute si entrée/sortie manquantes
                if (!$travail->date_heure_entree || !$travail->date_heure_sortie) {
                    $travail->save(); // on sauvegarde quand même les fonctions_id
                    continue;
                }

                // 3️⃣ Heure actuelle (on garde strictement les heures existantes)
                $heureDebut = Carbon::parse($travail->heure_debut_comptabiliser)->format('H:i:s');
                $heureFin = Carbon::parse($travail->heure_fin_comptabiliser)->format('H:i:s');

                // 4️⃣ Nouvelle date + heure (on remplace uniquement la date)
                $travail->heure_debut_comptabiliser =
                    Carbon::parse($travail->date_heure_entree)
                        ->setTimeFromTimeString($heureDebut);

                $travail->heure_fin_comptabiliser =
                    Carbon::parse($travail->date_heure_sortie)
                        ->setTimeFromTimeString($heureFin);

                // 5️⃣ Sauvegarde
                $travail->save();
            }
        });

        $this->info('Rectification des dates + fonctions_id terminée avec succès !');
    }

    private function correction20_11_2025_antsasany()
    {

        DB::transaction(function () {
            $travails = Travail::where('campagne_id',4)
                ->where('heure_travail_id',1)
                ->where('jours_travails_id',420)
                ->whereRaw('HOUR(date_heure_entree) = 6')
                ->get();

            foreach ($travails as $t) {
                $t->date_heure_entree = Carbon::parse($t->date_heure_entree)->format('Y-m-d').' 12:00:00';
                $t->heure_debut_comptabiliser = Carbon::parse($t->heure_debut_comptabiliser)->format('Y-m-d').' 06:00:00';
                $t->date_heure_sortie = Carbon::parse($t->date_heure_sortie)->format('Y-m-d').' 18:00:00';
                $t->heure_fin_comptabiliser = Carbon::parse($t->heure_fin_comptabiliser)->format('Y-m-d').' 18:00:00';
                $t->save();
            }
        });

        $this->info('Rectification des dates antsasany terminée avec succès !');

    }



}
