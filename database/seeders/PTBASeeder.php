<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PTBASeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ptbas')->insert([

            [
                'code_ptba' => 'PTBA-2025-DIG-001',
                'annee' => 2025,
                'nom_ptba' => 'Digitalisation des processus administratifs',
                'description' => 'Moderniser et sécuriser les procédures administratives',
                'budget_previsionnel' => 25000000,
                'statut' => 'validé',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],

            [
                'code_ptba' => 'PTBA-2025-FOR-002',
                'annee' => 2025,
                'nom_ptba' => 'Renforcement des capacités',
                'description' => 'Former le personnel aux nouvelles méthodes de travail',
                'budget_previsionnel' => 18000000,
                'statut' => 'validé',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],

            [
                'code_ptba' => 'PTBA-2025-INF-003',
                'annee' => 2025,
                'nom_ptba' => 'Amélioration des infrastructures',
                'description' => 'Réhabiliter et équiper les bureaux',
                'budget_previsionnel' => 32000000,
                'statut' => 'en attente',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],

            [
                'code_ptba' => 'PTBA-2025-COM-004',
                'annee' => 2025,
                'nom_ptba' => 'Communication institutionnelle',
                'description' => 'Améliorer la visibilité et la communication externe',
                'budget_previsionnel' => 9500000,
                'statut' => 'brouillon',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],

            [
                'code_ptba' => 'PTBA-2025-SUI-005',
                'annee' => 2025,
                'nom_ptba' => 'Suivi et évaluation',
                'description' => 'Renforcer le suivi des projets et nom_ptbas',
                'budget_previsionnel' => 12000000,
                'statut' => 'validé',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],

            [
                'code_ptba' => 'PTBA-2025-LOG-006',
                'annee' => 2025,
                'nom_ptba' => 'Logistique et approvisionnement',
                'description' => 'Assurer la disponibilité des matériels et fournitures',
                'budget_previsionnel' => 14000000,
                'statut' => 'en attente',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],

            [
                'code_ptba' => 'PTBA-2025-AUD-007',
                'annee' => 2025,
                'nom_ptba' => 'Audit interne',
                'description' => 'Renforcer la transparence financière et administrative',
                'budget_previsionnel' => 8000000,
                'statut' => 'validé',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],

            [
                'code_ptba' => 'PTBA-2025-PAR-008',
                'annee' => 2025,
                'nom_ptba' => 'Partenariats stratégiques',
                'description' => 'Développer des partenariats techniques et financiers',
                'budget_previsionnel' => 10000000,
                'statut' => 'brouillon',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],

            [
                'code_ptba' => 'PTBA-2025-ENV-009',
                'annee' => 2025,
                'nom_ptba' => 'Protection environnementale',
                'description' => 'Intégrer la dimension environnementale dans les projets',
                'budget_previsionnel' => 16000000,
                'statut' => 'validé',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],

            [
                'code_ptba' => 'PTBA-2025-INN-010',
                'annee' => 2025,
                'nom_ptba' => 'Innovation et recherche',
                'description' => 'Promouvoir des solutions innovantes',
                'budget_previsionnel' => 20000000,
                'statut' => 'en attente',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],
            [
                'code_ptba' => 'PTBA-2025-001',
                'annee' => 2025,
                'nom_ptba' => 'Renforcement institutionnel',
                'objectif' => 'Améliorer la gouvernance interne',
                'budget_previsionnel' => 15000000,
                'statut' => 'validé',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],
            [
                'code_ptba' => 'PTBA-2025-002',
                'annee' => 2025,
                'nom_ptba' => 'Digitalisation',
                'objectif' => 'Mise en place d’un système d’information',
                'budget_previsionnel' => 22000000,
                'statut' => 'en attente',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],
            [
                'code_ptba' => 'PTBA-2025-003',
                'annee' => 2025,
                'nom_ptba' => 'Formation',
                'objectif' => 'Renforcement des capacités du personnel',
                'budget_previsionnel' => 18000000,
                'statut' => 'validé',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],
            [
                'code_ptba' => 'PTBA-2025-004',
                'annee' => 2025,
                'nom_ptba' => 'Suivi et évaluation',
                'objectif' => 'Améliorer le pilotage des projets',
                'budget_previsionnel' => 12000000,
                'statut' => 'brouillon',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],
            [
                'code_ptba' => 'PTBA-2025-005',
                'annee' => 2025,
                'nom_ptba' => 'Communication',
                'objectif' => 'Renforcer la visibilité institutionnelle',
                'budget_previsionnel' => 9000000,
                'statut' => 'validé',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],
            [
                'code_ptba' => 'PTBA-2025-006',
                'annee' => 2025,
                'nom_ptba' => 'Infrastructure',
                'objectif' => 'Réhabilitation des locaux',
                'budget_previsionnel' => 30000000,
                'statut' => 'en attente',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],
            [
                'code_ptba' => 'PTBA-2025-007',
                'annee' => 2025,
                'nom_ptba' => 'Logistique',
                'objectif' => 'Acquisition de matériels',
                'budget_previsionnel' => 14000000,
                'statut' => 'validé',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],
            [
                'code_ptba' => 'PTBA-2025-008',
                'annee' => 2025,
                'nom_ptba' => 'Partenariats',
                'objectif' => 'Renforcer la collaboration externe',
                'budget_previsionnel' => 8000000,
                'statut' => 'brouillon',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],
            [
                'code_ptba' => 'PTBA-2025-009',
                'annee' => 2025,
                'nom_ptba' => 'Audit',
                'objectif' => 'Audit interne et financier',
                'budget_previsionnel' => 6000000,
                'statut' => 'validé',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],
            [
                'code_ptba' => 'PTBA-2025-010',
                'annee' => 2025,
                'nom_ptba' => 'Innovation',
                'objectif' => 'Développement de nouvelles approches',
                'budget_previsionnel' => 11000000,
                'statut' => 'en attente',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'user_id' => 4,
            ],
        ]);
    }
}
