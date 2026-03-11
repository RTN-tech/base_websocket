<?php

namespace App\Console\Commands;

use App\Models\Employes;
use App\Models\Inscription;
use App\Models\JoursTravails;
use App\Models\Travail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CopyDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:copy-data';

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
        $this->copyEmp();
//        $this->copyTravail();
//        $this->annee_travail();
    }

    private function copyEmp()
    {
        $db2 = DB::connection("mysql2");
        $emps = $db2->select("select * from employes");

        foreach ($emps as $e) {

            if ($e->notation != "C") {

                Employes::create(
                    [
//                        'id' => $e->id,
                        'numero' => $e->numero,
                        'matricule' => $e->matricule,
                        'photo' => "/fichiers/employee/" . $e->id . "/" . $e->photo,
                        'nom' => $e->nom,
                        'prenoms' => $e->prenoms,
                        'sexe' => $e->sexe,
                        'adresse' => $e->adresse,
                        'telephone' => $e->telephone,
                        'date_naissance' => $e->date_naissance,
                        'lieu_naissance' => $e->lieu_naissance,
                        'no_cin' => $e->no_cin,
                        'date_cin' => $e->date_cin,
                        'lieu_cin' => $e->lieu_cin,
                        'pieces_jointe' => $e->pieces_jointe,
                    ]
                );

                Inscription::create(
                    [
//                        'id' => $e->id,
                        'matricule' => $e->matricule,
                        'fonction_id' => $e->param_fonctions_id,
                        'affectation_id' => $e->param_affectation_id,
                        'heure_travail_id' => $e->param_heure_travail_id,
                        'campagne_id' => 2,
                        'station_id' => $e->param_station_id,
                        'notation' => $e->notation,
                        'blouse' => $e->blouse,
                        'statut_employe' => $e->statut_employe,
                        'employes_id' => $e->id,
                        'annee_travail' => $e->annee_travail,
                    ]
                );
            }

        }
    }

    public function copyTravail()
    {
        $db2 = DB::connection("mysql2");
        $travails = $db2->select("select * from employes_checkin_checkout");

        foreach ($travails as $trav) {

            $insc = Inscription::where('id', $trav->employes_id)->first();
            $jrs = JoursTravails::where('jour_key', $trav->key_jour)->first();

            $trv = Travail::create([
                'id' => $trav->id,
                'campagne_id' => 1,
                'inscription_id' => $trav->employes_id,
                'fonction_id' => $insc->fonction_id,
                'affectation_id' => $insc->affectation_id,
                'heure_travail_id' => $insc->heure_travail_id,
                'station_id' => $insc->station_id,
                'jours_travails_id' => $jrs->id,
                'heure_debut_comptabiliser' => $trav->heure_debut_comptabiliser,
                'heure_fin_comptabiliser' => $trav->heure_fin_comptabiliser,
                'heure_supp_in_statut' => $trav->heure_supp_entree_statut,
                'heure_supp_out_statut' => $trav->heure_supp_sortie_statut,
                'date_heure_entree' => $trav->date_heure_entree,
                'date_heure_sortie' => $trav->date_heure_sortie,
                'users_hs_entree_id' => $trav->users_id_heure_supp_entree,
                'users_hs_sortie_id' => $trav->users_id_heure_supp_sortie,
            ]);

//  `date_enregistrement_heure_supp_entree` datetime DEFAULT NULL,
//  `date_enregistrement_heure_supp_sortie` datetime DEFAULT NULL,
//  `date_heure_reel_entree` datetime DEFAULT NULL,
//  `date_heure_reel_sortie` datetime DEFAULT NULL,

            if ($trav->date_heure_reel_entree && ($trav->date_heure_reel_entree != null) && ($trav->date_heure_reel_entree != "")) {
                $trv->travail->historique->create([
                    'date_heure_check' => $trav->date_heure_reel_entree,
                    'user_id' => 2,
                    'inscription_id' => $trav->employes_id,
                    'type_check' => "ENTREE",
                ]);
            }
            if ($trav->date_heure_reel_sortie && ($trav->date_heure_reel_sortie != null) && ($trav->date_heure_reel_sortie != "")) {
                $trv->travail->historique->create([
                    'date_heure_check' => $trav->date_enregistrement_heure_supp_entree,
                    'user_id' => $trav->users_id_heure_supp_entree,
                    'inscription_id' => $trav->employes_id,
                    'type_check' => "SORTIE",
                ]);
            }
            if ($trav->heure_supp_entree_statut && ($trav->heure_supp_entree_statut === 1)) {
                $trv->travail->historique->create([
                    'date_heure_check' => $trav->date_enregistrement_heure_supp_entree,
                    'user_id' => $trav->users_id_heure_supp_entree,
                    'inscription_id' => $trav->employes_id,
                    'type_check' => "AUTORISATION_HEURE_SUP_ENTREE",
                ]);
            }
            if ($trav->heure_supp_sortie_statut && ($trav->heure_supp_sortie_statut === 1)) {
                $trv->travail->historique->create([
                    'date_heure_check' => $trav->date_enregistrement_heure_supp_sortie,
                    'user_id' => $trav->users_id_heure_supp_sortie,
                    'inscription_id' => $trav->employes_id,
                    'type_check' => "AUTORISATION_HEURE_SUP_SORTIE",
                ]);
            }

// `type_check` enum('ENTREE','SORTIE','SORTIE_PAUSE','ENTREE_PAUSE','AUTORISATION_HEURE_SUP_ENTREE','AUTORISATION_HEURE_SUP_SORTIE','SUPPRESSION_HEURE_SUP_ENTREE','SUPPRESSION_HEURE_SUP_SORTIE','VERIFICATION_IDENTITE') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,

        }
    }

    public function annee_travail()
    {
        $empls = Employes::with('inscription')->get();

        foreach ($empls as $empl) {

            $inscription = Inscription::where('employes_id', $empl->id)->first();

            $inscription->update(['annee_travail' => $empl->annee_travail]);
        }

    }

}
