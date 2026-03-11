<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    use HasFactory;

    protected $guarded = ['created_at', 'updated_at'];

    const PERMISSIONS_DATA = [
        [
            'key' => 'accueil',
            'label' => 'Accueil',
            'is_group' => true,
            'children' => [
                ['key' => 'accueil', 'label' => 'Afficher la page d\'accueil', 'routes' => ['accueil']],
            ],
        ],
        [
            'key' => 'plateforme-prise-main',
            'grand_label' => 'Plateforme de prise en main',
            'is_group' => true,
            'children' => [
                [
                    'key' => 'plateforme.dashboard',
                    'label' => 'Tableau de bord',
                    'is_group' => true,
                    'children' => [
                        ['key' => 'plateforme.dashboard.student', 'label' => 'Accès Tableau de bord agent apprenant', 'routes' => ['gestion.plateforme.dashboard.index.student']],
                        ['key' => 'plateforme.dashboard.admin', 'label' => 'Accès Tableau de bord Administrateur', 'routes' => ['gestion.plateforme.dashboard.index.admin']],
                    ],
                ],
                [
                    'key' => 'plateforme.parcours',
                    'label' => 'Gestion des parcours (programmes)',
                    'is_group' => true,
                    'children' => [
                        ['key' => 'plateforme.parcours.index', 'label' => 'Lister les parcours', 'routes' => ['gestion.plateforme.parcours.index', 'gestion.plateforme.parcours.liste']],
                        ['key' => 'plateforme.parcours.create', 'label' => 'Créer un parcours', 'routes' => ['gestion.plateforme.parcours.create', 'gestion.plateforme.parcours.store']],
                        ['key' => 'plateforme.parcours.show', 'label' => 'Voir un parcours', 'routes' => ['gestion.plateforme.parcours.show', 'gestion.plateforme.parcours.etude']],
                        ['key' => 'plateforme.parcours.edit', 'label' => 'Modifier un parcours', 'routes' => ['gestion.plateforme.parcours.edit', 'gestion.plateforme.parcours.update']],
                        ['key' => 'plateforme.parcours.destroy', 'label' => 'Supprimer un parcours', 'routes' => ['parcours.destroy']],
                        ['key' => 'plateforme.parcours.type', 'label' => 'Gérer les types de parcours', 'routes' => ['gestion.plateforme.parcours.type.store', 'gestion.plateforme.parcours.type.update', 'gestion.plateforme.parcours.type.destroy']],
                        ['key' => 'plateforme.parcours.progression', 'label' => 'Gérer les inscriptions et progressions', 'routes' => ['gestion.plateforme.parcours.inscription', 'gestion.plateforme.parcours.inscription.store', 'gestion.plateforme.parcours.home', 'gestion.plateforme.parcours.progression.update']],
                    ],
                ],
                [
                    'key' => 'plateforme.modules',
                    'label' => 'Gestion des modules',
                    'is_group' => true,
                    'children' => [
                        ['key' => 'plateforme.modules.index', 'label' => 'Lister les modules', 'routes' => ['gestion.plateforme.modules.index']],
                        ['key' => 'plateforme.modules.create', 'label' => 'Créer un module', 'routes' => ['gestion.plateforme.modules.create', 'gestion.plateforme.modules.store']],
                        ['key' => 'plateforme.modules.show', 'label' => 'Voir un module', 'routes' => ['gestion.plateforme.modules.show']],
                        ['key' => 'plateforme.modules.edit', 'label' => 'Modifier un module', 'routes' => ['gestion.plateforme.modules.edit', 'gestion.plateforme.modules.update']],
                        ['key' => 'plateforme.modules.destroy', 'label' => 'Supprimer un module', 'routes' => ['gestion.plateforme.modules.delete']],
                    ],
                ],
                [
                    'key' => 'plateforme.lecons',
                    'label' => 'Gestion des leçons',
                    'is_group' => true,
                    'children' => [
                        ['key' => 'plateforme.lecons.index', 'label' => 'Lister les leçons', 'routes' => ['gestion.plateforme.lecons.index']],
                        ['key' => 'plateforme.lecons.create', 'label' => 'Créer une leçon', 'routes' => ['gestion.plateforme.lecons.create', 'gestion.plateforme.lecons.store']],
                        ['key' => 'plateforme.lecons.show', 'label' => 'Voir une leçon', 'routes' => ['gestion.plateforme.lecons.show']],
                        ['key' => 'plateforme.lecons.edit', 'label' => 'Modifier une leçon', 'routes' => ['gestion.plateforme.lecons.edit', 'gestion.plateforme.lecons.update']],
                        ['key' => 'plateforme.lecons.destroy', 'label' => 'Supprimer une leçon', 'routes' => ['gestion.plateforme.lecons.delete']],
                    ],
                ],
                [
                    'key' => 'plateforme.ressources',
                    'label' => 'Gestion des ressources',
                    'is_group' => true,
                    'children' => [
                        ['key' => 'plateforme.ressources.index', 'label' => 'Lister les ressources', 'routes' => ['gestion.plateforme.ressources.index']],
                        ['key' => 'plateforme.ressources.create', 'label' => 'Ajouter une ressource', 'routes' => ['gestion.plateforme.ressources.create', 'gestion.plateforme.ressources.store']],
                        ['key' => 'plateforme.ressources.edit', 'label' => 'Modifier une ressource', 'routes' => ['gestion.plateforme.ressources.edit', 'gestion.plateforme.ressources.update', 'gestion.plateforme.ressources.update_multiple']],
                        ['key' => 'plateforme.ressources.show', 'label' => 'Voir/Streamer une ressource', 'routes' => ['gestion.plateforme.ressources.show', 'gestion.plateforme.ressources.stream']],
                        ['key' => 'plateforme.ressources.destroy', 'label' => 'Supprimer une ressource', 'routes' => ['gestion.plateforme.ressources.delete']],
                    ],
                ],
                [
                    'key' => 'plateforme.quizz',
                    'label' => 'Gestion des quizz',
                    'is_group' => true,
                    'children' => [
                        ['key' => 'plateforme.quizz.index', 'label' => 'Lister les quizz', 'routes' => ['gestion.plateforme.quizz.index', 'gestion.plateforme.quizz.liste']],
                        ['key' => 'plateforme.quizz.create', 'label' => 'Créer un quizz', 'routes' => ['gestion.plateforme.quizz.create', 'gestion.plateforme.quizz.store']],
                        ['key' => 'plateforme.quizz.show', 'label' => 'Voir un quizz', 'routes' => ['gestion.plateforme.quizz.show']],
                        ['key' => 'plateforme.quizz.edit', 'label' => 'Modifier un quizz', 'routes' => ['gestion.plateforme.quizz.edit', 'gestion.plateforme.quizz.update']],
                        ['key' => 'plateforme.quizz.destroy', 'label' => 'Supprimer un quizz', 'routes' => ['gestion.plateforme.quizz.delete']],
                    ],
                ],
            ],
        ],
        [
            'key' => 'gestion-utilisateurs',
            'grand_label' => 'Gestion des utilisateurs & Sécurité',
            'is_group' => true,
            'children' => [
                [
                    'key' => 'users',
                    'label' => 'Utilisateurs',
                    'is_group' => true,
                    'children' => [
                        ['key' => 'user.index', 'label' => 'Lister les utilisateurs', 'routes' => ['user.gestion.user.index']],
                        ['key' => 'user.store', 'label' => 'Créer un utilisateur', 'routes' => ['user.gestion.user.store']],
                        ['key' => 'user.update', 'label' => 'Modifier un utilisateur', 'routes' => ['user.gestion.user.update']],
                        ['key' => 'user.destroy', 'label' => 'Supprimer un utilisateur', 'routes' => ['user.gestion.user.destroy']],
                    ],
                ],
                [
                    'key' => 'roles',
                    'label' => 'Rôles & Permissions',
                    'is_group' => true,
                    'children' => [
                        ['key' => 'role.index', 'label' => 'Gérer les rôles', 'routes' => ['user.gestion.user.role.index']],
                        ['key' => 'role.store', 'label' => 'Créer un rôle', 'routes' => ['user.gestion.user.role.store']],
                        ['key' => 'role.update', 'label' => 'Modifier un rôle', 'routes' => ['user.gestion.user.role.update']],
                        ['key' => 'role.destroy', 'label' => 'Supprimer un rôle', 'routes' => ['user.gestion.user.role.destroy']],
                        ['key' => 'permission.index', 'label' => 'Gérer les permissions', 'routes' => ['user.gestion.user.permission.index']],
                        ['key' => 'permission.update', 'label' => 'Mettre à jour les permissions', 'routes' => ['user.gestion.user.permission.update']],
                    ],
                ],
            ],    
        ],
    ];

}
