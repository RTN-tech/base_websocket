<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Ptba;

class PTTSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ptbas = Ptba::all();

        foreach ($ptbas as $ptba) {
            DB::table('ptts')->insert([
                [
                    'ptba_id' => $ptba->id,
                    'code_ptt' => 'PTT-' . $ptba->code_ptba . '-T1',
                    'nom_ptt' => 'Trimestre 1 - ' . $ptba->nom_ptba,
                    'numero_trimestre' => 'T1',
                    'date_debut' => Carbon::create(2025, 1, 1),
                    'date_fin' => Carbon::create(2025, 3, 31),
                    'statut' => 'en cours',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
                [
                    'ptba_id' => $ptba->id,
                    'code_ptt' => 'PTT-' . $ptba->code_ptba . '-T2',
                    'nom_ptt' => 'Trimestre 2 - ' . $ptba->nom_ptba,
                    'numero_trimestre' => 'T2',
                    'date_debut' => Carbon::create(2025, 4, 1),
                    'date_fin' => Carbon::create(2025, 6, 30),
                    'statut' => 'planifié',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
                [
                    'ptba_id' => $ptba->id,
                    'code_ptt' => 'PTT-' . $ptba->code_ptba . '-T3',
                    'nom_ptt' => 'Trimestre 3 - ' . $ptba->nom_ptba,
                    'numero_trimestre' => 'T3',
                    'date_debut' => Carbon::create(2025, 7, 1),
                    'date_fin' => Carbon::create(2025, 9, 30),
                    'statut' => 'planifié',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
                [
                    'ptba_id' => $ptba->id,
                    'code_ptt' => 'PTT-' . $ptba->code_ptba . '-T4',
                    'nom_ptt' => 'Trimestre 4 - ' . $ptba->nom_ptba,
                    'numero_trimestre' => 'T4',
                    'date_debut' => Carbon::create(2025, 10, 1),
                    'date_fin' => Carbon::create(2025, 12, 31),
                    'statut' => 'planifié',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
            ]);
        }
    }
}
