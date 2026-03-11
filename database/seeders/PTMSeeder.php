<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Ptt;
use App\Models\User;

class PTMSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ptts = Ptt::all();
        $users = User::limit(3)->get();

        $descriptions = [
            'Réalisation des activités principales du programme',
            'Suivi de l\'exécution des tâches planifiées',
            'Coordination avec les parties prenantes',
            'Contrôle de qualité et conformité',
            'Rapport d\'avancement mensuel',
        ];

        $counter = 0;
        foreach ($ptts as $ptt) {
            $responsable = $users->isNotEmpty() ? $users[$counter % $users->count()] : null;

            for ($i = 1; $i <= 3; $i++) {
                $dateDebut = Carbon::parse($ptt->date_debut)->addDays(($i - 1) * 20);
                $dateFin = Carbon::parse($ptt->date_debut)->addDays($i * 20);

                DB::table('ptms')->insert([
                    'ptt_id' => $ptt->id,
                    'titre_ptm' => 'PTM ' . $ptt->numero_trimestre . ' - Étape ' . $i . ' - ' . $ptt->nom_ptt,
                    'description_ptm' => $descriptions[($counter + $i) % count($descriptions)],
                    'date_debut_ptm' => $dateDebut,
                    'date_fin_ptm' => $dateFin,
                    'responsable_ptm_id' => json_encode(["1","2","4","5","6"]) ,
                    'statut_ptm' => $counter % 3 === 0 ? 'complété' : ($counter % 3 === 1 ? 'en cours' : 'planifié'),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

            $counter++;
        }
    }
}
