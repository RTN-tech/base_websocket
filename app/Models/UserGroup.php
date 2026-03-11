<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserGroup extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $guarded = ['created_at, updated_at'];

    protected $casts = [
        'privileges' => 'array',
        'routes' => 'array',
    ];

    public static $privileges = [

        [
            "title" => "Etats",
            "key" => "etat",
            "disableCheckbox" => true,
            "routes" => [],
            "children" => [
                [
                    "title" => "Etats Quota",
                    "key" => "etatquota",
                    "routes" => ["etat.quota"],
                    "with" => ["etat"],
                    "children" => [
                        [
                            "title" => "Imprimer",
                            "key" => "etat-quota.imprimer",
                            "routes" => ["etat-quota.imprimer"],
                            "with" => ["etat", "etatquota"],
                        ]
                    ]
                ],
                [
                    "title" => "Etats Avances",
                    "key" => "etatavance",
                    "routes" => ["etat.avance"],
                    "with" => ["etat"],
                ],

                [
                    "title" => "Etats Remboursement Avances",
                    "key" => "etatremboursementavance",
                    "routes" => ["etat.remboursement.avance"],
                    "with" => ["etat"],
                ],

                [
                    "title" => "Tracabilités completes",
                    "key" => "tracabilitecomplete",
                    "routes" => ["tracabilite.complete", "tracabilite.index"],
                    "with" => ["etat"],
                ],
                [
                    "title" => "Etats réceptions",
                    "key" => "etat_receptions",
                    "routes" => ["arrivee_reception.print_etat"],
                    "with" => ["etat"],
                    "children" => [
                        [
                            "title" => "Imprimer PDF",
                            "key" => "arrivee_reception.print_etat_pdf",
                            "routes" => ["arrivee_reception.print_etat_pdf"],
                            "with" => ["etat", "etat_receptions"],
                        ]
                    ]
                ],

                [
                    "title" => "Etats de Livraison",
                    "key" => "etat_livraison",
                    "routes" => ["registre_reception.etat_livraison"],
                    "with" => ["etat"],
                ],

                [
                    "title" => "Etats des soufrages",
                    "key" => "etatsoufrage",
                    "routes" => ["soufrage.etat"],
                    "with" => ["etat"],
                ],
                [
                    "title" => "Etats des paletisations",
                    "key" => "etatpalette",
                    "routes" => ["palette.etat"],
                    "with" => ["etat"],
                ],
                [
                    "title" => "Etats des expeditions",
                    "key" => "etatexpedition",
                    "routes" => ["expedition.etat"],
                    "with" => ["etat"],
                    "children" => [
                        [
                            "title" => "Imprimer",
                            "key" => "expedition.imprimer",
                            "routes" => ["expedition.imprimer"],
                            "with" => ["etat", "etatexpedition"],
                        ]
                    ]
                ],
                [
                    "title" => "Suivi Client",
                    "key" => "dashboard_client_stats",
                    "routes" => ["dashboard.client_stats"],
                    "with" => ["etat"],
                ],
                [
                    "title" => "Analyse par date",
                    "key" => "analyse_par_date",
                    "routes" => ["analyse_par_date.index"],
                    "with" => ["etat"],
                    "children" => [
                        [
                            "title" => "Imprimer l\'analyse",
                            "key" => "analyse_par_date.print_analyse",
                            "routes" => ["analyse_par_date.print_analyse"],
                            "with" => ["etat", "analyse_par_date"],
                        ]
                    ]
                ],
            ]

        ],
        [
            "title" => "Traçabilite",
            "key" => "traca",
            "disableCheckbox" => true,
            "checked" => true,
            "routes" => [],
            "children" => [
                [
                    "title" => "Traça Soufrages",
                    "key" => "tracasoufrage",
                    "routes" => ["traca.soufrage"],
                    "with" => ["traca"],
                    "children" => [
                        [
                            "title" => "Imprimer",
                            "key" => "traca.soufrage.imprimer",
                            "routes" => ["traca.soufrage.imprimer"],
                            "with" => ["traca", "tracasoufrage"],
                        ]
                    ]
                ],
                [
                    "title" => "Traça Palettisation",
                    "key" => "tracapalettisation",
                    "routes" => ["traca.palettisation"],
                    "with" => ["traca"],
                    "children" => [
                        [
                            "title" => "Imprimer",
                            "key" => "traca.palettisation.imprimer",
                            "routes" => ["traca.palettisation.imprimer"],
                            "with" => ["traca", "tracapalettisation"],
                        ]
                    ]
                ],
            ]
        ],
        [
            "title" => "Employés",
            "key" => "employee",
            "disableCheckbox" => true,
            "checked" => true,
            "routes" => [],
            "children" => [
                [
                    "title" => "Liste des employés",
                    "key" => "liste_employee",
                    "routes" => ["employees.index"],
                    "with" => ["employee"],
                    "param" => ["statut_employe" => "ACTIF"],
                    "children" => [
                        [
                            "title" => "Export Excel",
                            "key" => "print_whith_signature.export_excel",
                            "routes" => ["print_whith_signature.export_excel"],
                            "with" => ["employee", "liste_employee"],
                        ],
                        [
                            "title" => "Renouveler",
                            "key" => "employees.renouvele",
                            "routes" => ["employees.renouvele"],
                            "with" => ["employee", "liste_employee"],
                        ],
                        [
                            "title" => "Imprimer Fiche",
                            "key" => "employee.print_fiche",
                            "routes" => ["employee.print_fiche"],
                            "with" => ["employee", "liste_employee"],
                        ],
                        [
                            "title" => "Imprimer Liste",
                            "key" => "employee.print_list",
                            "routes" => ["employee.print_list", "employee.print_listes"],
                            "with" => ["employee", "liste_employee"],
                        ],
                        [
                            "title" => "Imprimer Liste de tous",
                            "key" => "employee.print_list_all",
                            "routes" => ["employee.print_list_all"],
                            "with" => ["employee", "liste_employee"],
                        ],
                        [
                            "title" => "Imprimer Liste avec signature",
                            "key" => "employee.print_list_with_signature",
                            "routes" => ["employee.print_list_with_signature"],
                            "with" => ["employee", "liste_employee"],
                        ],
                        [
                            "title" => "Imprimer Liste de tous avec signature",
                            "key" => "employee.print_list_all_with_signature",
                            "routes" => ["employee.print_list_all_with_signature"],
                            "with" => ["employee", "liste_employee"],
                        ],
                        [
                            "title" => "Imprimer Badge",
                            "key" => "employee.print_badge",
                            "routes" => ["employee.print_badge"],
                            "with" => ["employee", "liste_employee"],
                        ],
                        [
                            "title" => "Imprimer Liste par table",
                            "key" => "employee.print_listes_par_table",
                            "routes" => ["employee.print_listes_par_table"],
                            "with" => ["employee", "liste_employee"],
                        ],
                    ]
                ],
                [
                    "title" => "Ajouter des employés",
                    "key" => "ajouter_employee",
                    "routes" => ["employees.create", "employees.edit", "inscription.show", "inscription.showjt"],
                    "with" => ["employee"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "employees.store",
                            "routes" => ["employees.store"],
                            "with" => ["employee", "ajouter_employee"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "employees.destroy",
                            "routes" => ["employees.destroy", "employees.delete"],
                            "with" => ["employee", "ajouter_employee"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "employees.update",
                            "routes" => ["employees.update"],
                            "with" => ["employee", "ajouter_employee"],
                        ],
                    ]
                ],
            ]
        ],
        [
            "title" => "Présence & Paie",
            "key" => "presences",
            "disableCheckbox" => true,
            "checked" => true,
            "routes" => [],
            "children" => [
                [
                    "title" => "Présence des employés",
                    "key" => "presence",
                    "routes" => ["historique_absence.index", "historique_scan.index", "presence.index", "presence.create", "presence.edit", "inscription.show", "inscription.showjt"],
                    "with" => ["presences"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "presence.store",
                            "routes" => ["presence.store"],
                            "with" => ["presences", "presence"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "presence.update",
                            "routes" => ["presence.update"],
                            "with" => ["presences", "presence"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "presence.destroy",
                            "routes" => ["presence.destroy", "presence.delete"],
                            "with" => ["presences", "presence"],
                        ],
                        [
                            "title" => "Ajustement",
                            "key" => "presence.ajust_hes",
                            "routes" => ["presence.ajust_hes"],
                            "with" => ["presences", "presence"],
                        ],
                    ]
                ],
                [
                    "title" => "Fiche de paie des employés",
                    "key" => "fiche_paie",
                    "routes" => ["fiche_paie.index"],
                    "with" => ["presences"],
                    "children" => [
                        [
                            "title" => "Imprimer",
                            "key" => "fiche_paie.print_fiche",
                            "routes" => ["fiche_paie.print_fiche"],
                            "with" => ["presences", "fiche_paie"],
                        ]
                    ]
                ],
                [
                    "title" => "Etat de paie des employés",
                    "key" => "etat_paie",
                    "routes" => ["etat_paie.index"],
                    "with" => ["presences"],
                    "children" => [
                        [
                            "title" => "Imprimer",
                            "key" => "etat_paie.print",
                            "routes" => ["etat_paie.print"],
                            "with" => ["presences", "etat_paie"],
                        ],
                        [
                            "title" => "Imprimer General",
                            "key" => "etat_paie_generale.print",
                            "routes" => ["etat_paie_generale.print"],
                            "with" => ["presences", "etat_paie"],
                        ]
                    ]
                ],
            ]
        ],
        [
            "title" => "Paramètres",
            "key" => "parametres",
            "disableCheckbox" => true,
            "checked" => true,
            "routes" => [],
            "children" => [
                [
                    "title" => "Affectations",
                    "key" => "affectation",
                    "routes" => ["affectation.index", "affectation.create", "affectation.edit"],
                    "with" => ["parametres"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "affectation.store",
                            "routes" => ["affectation.store"],
                            "with" => ["parametres", "affectation"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "affectation.update",
                            "routes" => ["affectation.update"],
                            "with" => ["parametres", "affectation"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "affectation.destroy",
                            "routes" => ["affectation.destroy"],
                            "with" => ["parametres", "affectation"],
                        ],
                    ]
                ],
                [
                    "title" => "Stations",
                    "key" => "station",
                    "routes" => ["station.index", "station.create", "station.edit"],
                    "with" => ["parametres"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "station.store",
                            "routes" => ["station.store"],
                            "with" => ["parametres", "station"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "station.update",
                            "routes" => ["station.update"],
                            "with" => ["parametres", "station"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "station.destroy",
                            "routes" => ["station.destroy"],
                            "with" => ["parametres", "station"],
                        ],
                    ]
                ],
                [
                    "title" => "Fonctions",
                    "key" => "fonction",
                    "routes" => ["fonction.index", "fonction.create", "fonction.edit"],
                    "with" => ["parametres"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "fonction.store",
                            "routes" => ["fonction.store"],
                            "with" => ["parametres", "fonction"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "fonction.update",
                            "routes" => ["fonction.update"],
                            "with" => ["parametres", "fonction"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "fonction.destroy",
                            "routes" => ["fonction.destroy"],
                            "with" => ["parametres", "fonction"],
                        ],
                    ]
                ],
                [
                    "title" => "Heure de travail",
                    "key" => "heure-travail",
                    "routes" => ["heure-travail.index", "heure-travail.create", "heure-travail.edit"],
                    "with" => ["parametres"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "heure-travail.store",
                            "routes" => ["heure-travail.store"],
                            "with" => ["parametres", "heure-travail"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "heure-travail.update",
                            "routes" => ["heure-travail.update"],
                            "with" => ["parametres", "heure-travail"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "heure-travail.destroy",
                            "routes" => ["heure-travail.destroy"],
                            "with" => ["parametres", "heure-travail"],
                        ],
                    ]
                ],
                [
                    "title" => "Colisages",
                    "key" => "faireTrade",
                    "routes" => ["faireTrade.index", "faireTrade.create", "faireTrade.edit", "faireTrade.getByname"],
                    "with" => ["parametres"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "faireTrade.store",
                            "routes" => ["faireTrade.store"],
                            "with" => ["parametres", "faireTrade"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "faireTrade.update",
                            "routes" => ["faireTrade.update"],
                            "with" => ["parametres", "faireTrade"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "faireTrade.destroy",
                            "routes" => ["faireTrade.destroy"],
                            "with" => ["parametres", "faireTrade"],
                        ],
                    ]
                ], [
                    "title" => "Tables",
                    "key" => "table",
                    "routes" => ["table.index", "table.create", "table.edit"],
                    "with" => ["parametres"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "table.store",
                            "routes" => ["table.store"],
                            "with" => ["parametres", "table"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "table.update",
                            "routes" => ["table.update"],
                            "with" => ["parametres", "table"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "table.destroy",
                            "routes" => ["table.destroy"],
                            "with" => ["parametres", "table"],
                        ],
                    ]
                ],
                [
                    "title" => "Parametre de congés",
                    "key" => "parametredeconge",
                    "routes" => ["parametredeconge.index", "parametredeconge.create", "parametredeconge.edit", "congeAnnuel.index", "congeAnnuel.create", "congeAnnuel.edit", "typeConge.index", "typeConge.create", "typeConge.edit"],
                    "with" => ["parametres"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "parametredeconge.store",
                            "routes" => ["parametredeconge.store", "congeAnnuel.store", "typeConge.store"],
                            "with" => ["parametres", "parametredeconge"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "parametredeconge.update",
                            "routes" => ["parametredeconge.update", "congeAnnuel.update", "typeConge.update"],
                            "with" => ["parametres", "parametredeconge"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "parametredeconge.destroy",
                            "routes" => ["parametredeconge.destroy", "congeAnnuel.destroy", "typeConge.destroy"],
                            "with" => ["parametres", "parametredeconge"],
                        ],
                    ]
                ],
                [
                    "title" => "Signatures",
                    "key" => "signature",
                    "routes" => ["signature.index", "signature.create"],
                    "with" => ["parametres"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "signature.store",
                            "routes" => ["signature.store"],
                            "with" => ["parametres", "signature"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "signature.update",
                            "routes" => ["signature.update"],
                            "with" => ["parametres", "signature"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "signature.destroy",
                            "routes" => ["signature.destroy"],
                            "with" => ["parametres", "signature"],
                        ],
                    ]
                ],
                [
                    "title" => "Type de consommation",
                    "key" => "typeconsommable",
                    "routes" => ["typeconsommable.index"],
                    "with" => ["parametres"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "pointage.store",
                            "routes" => ["typeconsommable.store"],
                            "with" => ["parametres", "typeconsommable"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "typeconsommable.update",
                            "routes" => ["typeconsommable.update"],
                            "with" => ["parametres", "typeconsommable"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "typeconsommable.destroy",
                            "routes" => ["typeconsommable.destroy"],
                            "with" => ["parametres", "typeconsommable"],
                        ],
                    ]
                ],
                [
                    "title" => "Information société",
                    "key" => "societe",
                    "routes" => ["societe.index", "societe.create"],
                    "with" => ["parametres"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "societe.store",
                            "routes" => ["societe.store"],
                            "with" => ["parametres", "societe"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "societe.update",
                            "routes" => ["societe.update"],
                            "with" => ["parametres", "societe"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "societe.destroy",
                            "routes" => ["societe.destroy"],
                            "with" => ["parametres", "societe"],
                        ],
                    ]
                ],
            ]
        ],
        [
            "title" => "Base de données",
            "key" => "base_de_donnees",
            "disableCheckbox" => true,
            "routes" => [],
            "children" => [
                [
                    "title" => "Producteurs",
                    "key" => "producteur",
                    "routes" => ["producteur.index", "producteur.create"],
                    "with" => ["base_de_donnees"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "producteur.store",
                            "routes" => ["producteur.store"],
                            "with" => ["base_de_donnees", "producteur"],
                        ],
                        [
                            "title" => "modification",
                            "key" => "producteur.update",
                            "routes" => ["producteur.update"],
                            "with" => ["base_de_donnees", "producteur"],
                        ],
                        [
                            "title" => "suppression",
                            "key" => "producteur.delete",
                            "routes" => ["producteur.destroy"],
                            "with" => ["base_de_donnees", "producteur"],
                        ],
                    ]
                ],
                [
                    "title" => "Transporteur",
                    "key" => "transporteur",
                    "routes" => ["transporteur.index", "transporteur.create"],
                    "with" => ["base_de_donnees"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "transporteur.store",
                            "routes" => ["transporteur.store"],
                            "with" => ["base_de_donnees", "transporteur"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "transporteur.update",
                            "routes" => ["transporteur.update"],
                            "with" => ["base_de_donnees", "transporteur"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "transporteur.destroy",
                            "routes" => ["transporteur.destroy"],
                            "with" => ["base_de_donnees", "transporteur"],
                        ],
                    ]

                ],
                [
                    "title" => "Véhicule",
                    "key" => "vehicule",
                    "routes" => ["vehicule.index", "vehicule.create"],
                    "with" => ["base_de_donnees"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "vehicule.store",
                            "routes" => ["vehicule.store"],
                            "with" => ["base_de_donnees", "vehicule"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "vehicule.update",
                            "routes" => ["vehicule.update"],
                            "with" => ["base_de_donnees", "vehicule"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "vehicule.destroy",
                            "routes" => ["vehicule.destroy"],
                            "with" => ["base_de_donnees", "vehicule"],
                        ],
                    ]
                ],
                [
                    "title" => "Conteneur",
                    "key" => "conteneur",
                    "routes" => ["conteneur.index", "conteneur.create"],
                    "with" => ["base_de_donnees"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "conteneur.store",
                            "routes" => ["conteneur.store"],
                            "with" => ["base_de_donnees", "conteneur"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "conteneur.update",
                            "routes" => ["conteneur.update"],
                            "with" => ["base_de_donnees", "conteneur"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "conteneur.destroy",
                            "routes" => ["conteneur.destroy"],
                            "with" => ["base_de_donnees", "conteneur"],
                        ],
                    ]
                ],
                [
                    "title" => "Clients",
                    "key" => "client",
                    "routes" => ["clients.index", "clients.create"],
                    "with" => ["base_de_donnees"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "client.store",
                            "routes" => ["clients.store"],
                            "with" => ["base_de_donnees", "client"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "client.update",
                            "routes" => ["clients.update"],
                            "with" => ["base_de_donnees", "client"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "client.destroy",
                            "routes" => ["clients.destroy"],
                            "with" => ["base_de_donnees", "client"],
                        ],
                    ]
                ],
                [
                    "title" => "Bateau",
                    "key" => "bateau",
                    "routes" => ["bateau.index", "bateau.create"],
                    "with" => ["base_de_donnees"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "bateau.store",
                            "routes" => ["bateau.store"],
                            "with" => ["base_de_donnees", "bateau"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "bateau.update",
                            "routes" => ["bateau.update"],
                            "with" => ["base_de_donnees", "bateau"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "bateau.destroy",
                            "routes" => ["bateau.destroy"],
                            "with" => ["base_de_donnees", "bateau"],
                        ],
                    ]
                ],
                [
                    "title" => "Box de souffre",
                    "key" => "boxsoufre",
                    "routes" => ["boxsoufre.index", "boxsoufre.create"],
                    "with" => ["base_de_donnees"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "boxsoufre.store",
                            "routes" => ["boxsoufre.store"],
                            "with" => ["base_de_donnees", "boxsoufre"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "boxsoufre.update",
                            "routes" => ["boxsoufre.update"],
                            "with" => ["base_de_donnees", "boxsoufre"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "boxsoufre.destroy",
                            "routes" => ["boxsoufre.destroy"],
                            "with" => ["base_de_donnees", "boxsoufre"],
                        ],
                    ]
                ],
                [
                    "title" => "Soufreurs",
                    "key" => "soufreur",
                    "routes" => ["soufreur.index", "soufreur.create"],
                    "with" => ["base_de_donnees"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "soufreur.store",
                            "routes" => ["soufreur.store"],
                            "with" => ["base_de_donnees", "soufreur"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "soufreur.update",
                            "routes" => ["soufreur.update"],
                            "with" => ["base_de_donnees", "soufreur"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "soufreur.destroy",
                            "routes" => ["soufreur.destroy"],
                            "with" => ["base_de_donnees", "soufreur"],
                        ],
                    ]
                ],
                [
                    "title" => "Parametre de Qualité",
                    "key" => "parametredequalite",
                    "routes" => [
                        "parametredequalite.index", "parametredequalite.create", "parametredequalite.edit",
                        "coloration.index", "coloration.create", "coloration.edit",
                        "diametre.index", "diametre.create", "diametre.edit",
                        "fraicheur.index", "fraicheur.create", "fraicheur.edit",
                        "humidite.index", "humidite.create", "humidite.edit",
                        "notation.index", "notation.create", "notation.edit",
                        "aspect_fraicheur.index", "aspect_fraicheur.create", "aspect_fraicheur.edit",
                        "aspect_generale.index", "aspect_generale.create", "aspect_generale.edit",
                        "signature.index", "signature.create", "signature.edit",
                        "soufrage.index", "soufrage.create", "soufrage.edit", "soufrage.etat", "soufrage.caissette"
                    ],
                    "with" => ["base_de_donnees"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "parametredequalite.store",
                            "routes" => ["parametredequalite.store", "coloration.store", "diametre.store", "fraicheur.store", "humidite.store", "notation.store", "aspect_fraicheur.store", "aspect_generale.store", "signature.store", "soufrage.store"],
                            "with" => ["base_de_donnees", "parametredequalite"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "parametredequalite.update",
                            "routes" => ["parametredequalite.update", "coloration.update", "diametre.update", "fraicheur.update", "humidite.update", "notation.update", "aspect_fraicheur.update", "aspect_generale.update", "signature.update", "signature.updates", "soufrage.update"],
                            "with" => ["base_de_donnees", "parametredequalite"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "parametredequalite.destroy",
                            "routes" => ["parametredequalite.destroy", "coloration.destroy", "diametre.destroy", "fraicheur.destroy", "humidite.destroy", "notation.destroy", "aspect_fraicheur.destroy", "aspect_generale.destroy", "signature.destroy", "soufrage.destroy"],
                            "with" => ["base_de_donnees", "parametredequalite"],
                        ],
                        [
                            "title" => "Validation Soufrage",
                            "key" => "soufrage.validate",
                            "routes" => ["soufrage.validate"],
                            "with" => ["base_de_donnees", "parametredequalite"],
                        ]
                    ]
                ],
                [
                    "title" => "Caisse",
                    "key" => "caisse",
                    "routes" => ["caisse.index", "caisse.create"],
                    "with" => ["base_de_donnees"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "caisse.store",
                            "routes" => ["caisse.store"],
                            "with" => ["base_de_donnees", "caisse"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "caisse.update",
                            "routes" => ["caisse.update"],
                            "with" => ["base_de_donnees", "caisse"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "caisse.destroy",
                            "routes" => ["caisse.destroy"],
                            "with" => ["base_de_donnees", "caisse"],
                        ],
                    ]
                ],
            ]
        ],
        [
            "title" => "Dossiers",
            "key" => "dossier",
            "disableCheckbox" => true,
            "checked" => true,
            "routes" => [],
            "children" => [
                [
                    "title" => "Campagne",
                    "key" => "campagne",
                    "routes" => ["campagne.index", "campagne.create", "campagne.edit", "campagne.select", "campagne.default"],
                    "with" => ["dossier"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "campagne.store",
                            "routes" => ["campagne.store"],
                            "with" => ["dossier", "campagne"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "campagne.update",
                            "routes" => ["campagne.update"],
                            "with" => ["dossier", "campagne"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "campagne.destroy",
                            "routes" => ["campagne.destroy"],
                            "with" => ["dossier", "campagne"],
                        ],
                        [
                            "title" => "Selectionner par défaut",
                            "key" => "campagne.default",
                            "routes" => ["campagne.default"],
                            "with" => ["dossier", "campagne"],
                        ],
                        [
                            "title" => "Choisit campagne",
                            "key" => "campagne.select",
                            "routes" => ["campagne.select"],
                            "with" => ["dossier", "campagne"],
                        ],

                    ]
                ],
                [
                    "title" => "Salaire",
                    "key" => "salaire",
                    "routes" => ["salaire.index", "salaire.create", "salaire.edit"],
                    "with" => ["dossier"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "salaire.store",
                            "routes" => ["salaire.store"],
                            "with" => ["dossier", "salaire"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "salaire.update",
                            "routes" => ["salaire.update"],
                            "with" => ["dossier", "salaire"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "salaire.destroy",
                            "routes" => ["salaire.destroy"],
                            "with" => ["dossier", "salaire"],
                        ],
                    ]
                ],
                [
                    "title" => "Jours de travails",
                    "key" => "jour_travails",
                    "routes" => ["jour_travails.index", "jour_travails.create"],
                    "with" => ["dossier"],
                    "children" => [
                        [
                            "title" => "Modification",
                            "key" => "jour_travails.update",
                            "routes" => ["jour_travails.update"],
                            "with" => ["dossier", "jour_travails"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "jour_travails.destroy",
                            "routes" => ["jour_travails.destroy"],
                            "with" => ["dossier", "jour_travails"],
                        ],
                    ]
                ],
                [
                    'title' => 'Objectif de campagne',
                    'key' => 'objectifdecampagne',
                    'routes' => ['objectifdecampagne.index'],
                    'with' => ['dossier'],
                    'children' => [
                        [
                            'title' => 'Modification',
                            'key' => 'objectifdecampagne.update',
                            'routes' => ['objectifdecampagne.update'],
                            'with' => ['dossier', 'objectifdecampagne'],
                        ],
                        [
                            'title' => 'Suppression',
                            'key' => 'objectifdecampagne.destroy',
                            'routes' => ['objectifdecampagne.destroy'],
                            'with' => ['dossier', 'objectifdecampagne'],
                        ],
                    ],
                ],
            ]
        ],
        [
            "title" => "Saisies",
            "key" => "saisie",
            "disableCheckbox" => true,
            "checked" => true,
            "routes" => [],
            "children" => [
                [
                    "title" => "Fiche de récolte (Quota)",
                    "key" => "fichederecolte",
                    "routes" => ["fichederecolte.index", "fichederecolte.create", "fichederecolte.show"],
                    "with" => ["saisie"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "fichederecolte.store",
                            "routes" => ["fichederecolte.store"],
                            "with" => ["saisie", "fichederecolte"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "fichederecolte.update",
                            "routes" => ["fichederecolte.update"],
                            "with" => ["saisie", "fichederecolte"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "fichederecolte.destroy",
                            "routes" => ["fichederecolte.destroy"],
                            "with" => ["saisie", "fichederecolte"],
                        ],
                        [
                            "title" => "Imprimer Fiche",
                            "key" => "fichederecolte.imprimer",
                            "routes" => ["fichederecolte.imprimer"],
                            "with" => ["saisie", "fichederecolte"],
                        ],
                        [
                            "title" => "Imprimer Contrat",
                            "key" => "fichederecolte.imprimer-contrat",
                            "routes" => ["fichederecolte.imprimer-contrat"],
                            "with" => ["saisie", "fichederecolte"],
                        ],
                    ]
                ],
                [
                    "title" => "Arrivé réception",
                    "key" => "arrivee_collecteur",
                    "routes" => ["registreReception.index", "registreReception.create", "arriveeProducteur.index", "arriveeProducteur.create", "arriveeProducteur.show", "arrivee_producteur.etat"],
                    "with" => ["saisie"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "arrivee_collecteur.store",
                            "routes" => ["registreReception.store", "arriveeProducteur.store"],
                            "with" => ["saisie", "arrivee_collecteur"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "arrivee_collecteur.update",
                            "routes" => ["registreReception.update", "arriveeProducteur.update"],
                            "with" => ["saisie", "arrivee_collecteur"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "arrivee_collecteur.destroy",
                            "routes" => ["arriveeProducteur.destroy"],
                            "with" => ["saisie", "arrivee_collecteur"],
                        ],
                        [
                            "title" => "Imprimer Fiche Quota",
                            "key" => "arriveeProducteur.print_fiche_quota",
                            "routes" => ["arriveeProducteur.print_fiche_quota"],
                            "with" => ["saisie", "arrivee_collecteur"],
                        ],
                        [
                            "title" => "Imprimer Etat PDF",
                            "key" => "arrivee_reception.print_etat_pdf",
                            "routes" => ["arrivee_reception.print_etat_pdf"],
                            "with" => ["saisie", "arrivee_collecteur"],
                        ],
                    ]
                ],
                [
                    "title" => "Registre réception",
                    "key" => "registre-reception",
                    "routes" => ["registreReception.index", "registreReception.create", "registreReception.show", "registre_reception.searchAvance", "registre_reception.show_peser", "registreReception.saveCaissette"],
                    "with" => ["saisie"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "registreReception.store",
                            "routes" => ["registreReception.store"],
                            "with" => ["saisie", "registre-reception"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "registreReception.update",
                            "routes" => ["registreReception.update"],
                            "with" => ["saisie", "registre-reception"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "registreReception.destroy",
                            "routes" => ["registreReception.destroy"],
                            "with" => ["saisie", "registre-reception"],
                        ],
                        [
                            "title" => "Imprimer Facture",
                            "key" => "registreReception.print_facture",
                            "routes" => ["registreReception.print_facture"],
                            "with" => ["saisie", "registre-reception"],
                        ],
                        [
                            "title" => "Imprimer Fiche Quota",
                            "key" => "registreReception.print_fiche_quota",
                            "routes" => ["registreReception.print_fiche_quota"],
                            "with" => ["saisie", "registre-reception"],
                        ],
                        [
                            "title" => "Imprimer PDF",
                            "key" => "registreReception.printPDF",
                            "routes" => ["registreReception.printPDF"],
                            "with" => ["saisie", "registre-reception"],
                        ],
                        [
                            "title" => "Valider",
                            "key" => "registreReception.valider",
                            "routes" => ["registreReception.valider"],
                            "with" => ["saisie", "registre-reception"],
                        ],
                        [
                            "title" => "Dévalider",
                            "key" => "registreReception.un_valider",
                            "routes" => ["registreReception.un_valider"],
                            "with" => ["saisie", "registre-reception"],
                        ],
                        [
                            "title" => "Réinitialiser",
                            "key" => "registreReception.reinitialize",
                            "routes" => ["registreReception.reinitialize"],
                            "with" => ["saisie", "registre-reception"],
                        ],
                        [
                            "title" => "Export excel",
                            "key" => "export.registreReception",
                            "routes" => ["export.registreReception"],
                            "with" => ["saisie", "registre-reception"],
                        ],
//                        [
//                            "title" => "Enregistrer Caissette",
//                            "key" => "registreReception.saveCaissette",
//                            "routes" => ["registreReception.saveCaissette"],
//                            "with" => ["saisie", "registre-reception"],
//                        ]

                    ]
                ],
                [
                    "title" => "Facturation producteur",
                    "key" => "facture-producteur",
                    "routes" => ["facturation-producteur.index", "facturation-producteur.create", "facturation-producteur.show"],
                    "with" => ["saisie"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "facturation-producteur.store",
                            "routes" => ["facturation-producteur.store"],
                            "with" => ["saisie", "facture-producteur"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "facturation-producteur.update",
                            "routes" => ["facturation-producteur.update"],
                            "with" => ["saisie", "facture-producteur"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "facturation-producteur.destroy",
                            "routes" => ["facturation-producteur.destroy"],
                            "with" => ["saisie", "facture-producteur"],
                        ],
                        [
                            "title" => "Imprimer",
                            "key" => "facturation-producteur.print",
                            "routes" => ["facturation-producteur.print"],
                            "with" => ["saisie", "facture-producteur"],
                        ],
                    ]
                ],
                [
                    "title" => "Soufrages",
                    "key" => "soufrage",
                    "routes" => ["soufrage.index", "soufrage.create", "soufrage.show"],
                    "with" => ["saisie"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "soufrage.store",
                            "routes" => ["soufrage.store"],
                            "with" => ["saisie", "soufrage"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "soufrage.update",
                            "routes" => ["soufrage.update"],
                            "with" => ["saisie", "soufrage"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "soufrage.destroy",
                            "routes" => ["soufrage.destroy"],
                            "with" => ["saisie", "soufrage"],
                        ],
                    ]
                ],
                [
                    "title" => "Palettisations",
                    "key" => "palette",
                    "routes" => ["palette.index", "palette.create", "palette.show", "palette.etat", "total-cartons", "palette.calculate", "palette.check", "soufrage.codetracabilites"],
                    "with" => ["saisie"],
                    "children" => [
//                        [
//                            "title" => "Enregistrement",
//                            "key" => "palette.store",
//                            "routes" => ["palette.store"],
//                            "with" => ["saisie", "palette"],
//                        ],
                        [
                            "title" => "Enregistrement",
                            "key" => "palette.storePaletteSolution",
                            "routes" => ["palette.storePaletteSolution"],
                            "with" => ["saisie", "palette.storePaletteSolution"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "palette.update",
                            "routes" => ["palette.update", "palette.updatePaletteSolution"],
                            "with" => ["saisie", "palette"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "palette.destroy",
                            "routes" => ["palette.destroy"],
                            "with" => ["saisie", "palette"],
                        ],
                    ]
                ],
                [
                    "title" => "Pesée de Palette",
                    "key" => "pesepalette",
                    "routes" => ["palette.pese", "palette.poidsreel"],
                    "with" => ["saisie"],
                ],
                [
                    "title" => "Expéditions",
                    "key" => "expedition",
                    "routes" => ["expedition.index", "expedition.create", "expedition.show"],
                    "with" => ["saisie"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "expedition.store",
                            "routes" => ["expedition.store", "expedition.storeExpeditionProvisoire",],
                            "with" => ["saisie", "expedition"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "expedition.update",
                            "routes" => ["expedition.update", "expedition.updateType", "expedition.updateExpeditionProvisoire"],
                            "with" => ["saisie", "expedition"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "expedition.destroy",
                            "routes" => ["expedition.destroy"],
                            "with" => ["saisie", "expedition"],
                        ],
                        [
                            "title" => "Impression",
                            "key" => "expedition.imprimer",
                            "routes" => ["expedition.imprimer"],
                            "with" => ["saisie", "expedition"],
                        ],
                        [
                            "title" => "Depart de vehicule",
                            "key" => "expedition.depart",
                            "routes" => ["expedition.depart"],
                            "with" => ["saisie", "expedition"],
                        ],
                        [
                            "title" => "Etats",
                            "key" => "expedition.etat",
                            "routes" => ["expedition.etat"],
                            "with" => ["saisie", "expedition"],
                        ],
                        [
                            "title" => "Valider au port",
                            "key" => "arrive.port",
                            "routes" => ["arrive.port"],
                            "with" => ["saisie", "expedition"],
                        ],
                    ]
                ],
                [
                    "title" => "Avance",
                    "key" => "avance",
                    "routes" => ["avance.index", "avance.create", "avance.show"],
                    "with" => ["saisie"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "avance.store",
                            "routes" => ["avance.store"],
                            "with" => ["saisie", "avance"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "avance.update",
                            "routes" => ["avance.update"],
                            "with" => ["saisie", "avance"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "avance.destroy",
                            "routes" => ["avance.destroy"],
                            "with" => ["saisie", "avance"],
                        ],
                        [
                            "title" => "Imprimer",
                            "key" => "avance.print",
                            "routes" => ["avance.print"],
                            "with" => ["saisie", "avance"],
                        ],
                    ]
                ],

                [
                    "title" => "Remboursement avance",
                    "key" => "remboursement-avance",
                    "routes" => ["remboursement-avance.index", "remboursement-avance.create", "remboursement-avance.show"],
                    "with" => ["saisie"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "remboursement-avance.store",
                            "routes" => ["remboursement-avance.store"],
                            "with" => ["saisie", "remboursement-avance"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "remboursement-avance.update",
                            "routes" => ["remboursement-avance.update"],
                            "with" => ["saisie", "remboursement-avance"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "remboursement-avance.destroy",
                            "routes" => ["remboursement-avance.destroy"],
                            "with" => ["saisie", "remboursement-avance"],
                        ],
                    ]
                ],
//
//                [
//                    "title" => "Pointage",
//                    "key" => "pointage",
//                    "routes" => ["pointage.index"],
//                    "with" => ["saisie"],
//                    "children" => [
//                        [
//                            "title" => "Enregistrement",
//                            "key" => "pointage.store",
//                            "routes" => ["pointage.store"],
//                            "with" => ["saisie", "pointage"],
//                        ],
//                        [
//                            "title" => "Modification",
//                            "key" => "pointage.update",
//                            "routes" => ["pointage.update"],
//                            "with" => ["saisie", "pointage"],
//                        ],
//                        [
//                            "title" => "Suppression",
//                            "key" => "pointage.destroy",
//                            "routes" => ["pointage.destroy"],
//                            "with" => ["saisie", "pointage"],
//                        ],
//                    ]
//                ],
//                [
//                    "title" => "Empotage",
//                    "key" => "empotage",
//                    "routes" => ["empotage.index"],
//                    "with" => ["saisie"],
//                    "children" => [
//                        [
//                            "title" => "Enregistrement",
//                            "key" => "empotage.store",
//                            "routes" => ["empotage.store"],
//                            "with" => ["saisie", "empotage"],
//                        ],
//                        [
//                            "title" => "Modification",
//                            "key" => "empotage.update",
//                            "routes" => ["empotage.update"],
//                            "with" => ["saisie", "empotage"],
//                        ],
//                        [
//                            "title" => "Suppression",
//                            "key" => "empotage.destroy",
//                            "routes" => ["empotage.destroy"],
//                            "with" => ["saisie", "empotage"],
//                        ],
//                    ]
//                ],
//                [
//                    "title" => "Objectifs Journaliers",
//                    "key" => "objectif_journalier",
//                    "routes" => ["objectifjournaliers.index"],
//                    "with" => ["saisie"],
//                    "children" => [
//                        [
//                            "title" => "Enregistrement",
//                            "key" => "objectif_journalier.store",
//                            "routes" => ["objectifjournaliers.store"],
//                            "with" => ["saisie", "objectif_journalier"],
//                        ],
//                        [
//                            "title" => "Modification",
//                            "key" => "objectif_journalier.update",
//                            "routes" => ["objectifjournaliers.update"],
//                            "with" => ["saisie", "objectif_journalier"],
//                        ],
//                        [
//                            "title" => "Suppression",
//                            "key" => "objectif_journalier.destroy",
//                            "routes" => ["objectifjournaliers.destroy"],
//                            "with" => ["saisie", "objectif_journalier"],
//                        ],
//                    ]
//                ],
//                [
//                    "title" => "Dechets",
//                    "key" => "dechets",
//                    "routes" => ["dechets.index"],
//                    "with" => ["saisie"],
//                    "children" => [
//                        [
//                            "title" => "Enregistrement",
//                            "key" => "dechets.store",
//                            "routes" => ["dechets.store"],
//                            "with" => ["saisie", "dechets"],
//                        ],
//                        [
//                            "title" => "Modification",
//                            "key" => "dechets.update",
//                            "routes" => ["dechets.update"],
//                            "with" => ["saisie", "dechets"],
//                        ],
//                        [
//                            "title" => "Suppression",
//                            "key" => "dechets.destroy",
//                            "routes" => ["dechets.destroy"],
//                            "with" => ["saisie", "dechets"],
//                        ],
//                    ]
//                ],
            ]
        ],
//        [
//            "title" => "Gestion de Stock",
//            "key" => "stock",
//            "disableCheckbox" => true,
//            "checked" => true,
//            "routes" => [],
//            "children" => [
//                [
//                    "title" => "Inventaire",
//                    "key" => "inventaire",
//                    "routes" => ["inventaire.index"],
//                    "with" => ["stock"],
//                    "children" => [
//                        [
//                            "title" => "Enregistrement",
//                            "key" => "inventaire.store",
//                            "routes" => ["inventaire.store"],
//                            "with" => ["stock", "inventaire"],
//
//                        ],
//                        [
//                            "title" => "Modification",
//                            "key" => "inventaire.update",
//                            "routes" => ["inventaire.update"],
//                            "with" => ["stock", "inventaire"],
//
//                        ],
//                        [
//                            "title" => "Suppression",
//                            "key" => "inventaire.destroy",
//                            "routes" => ["inventaire.destroy"],
//                            "with" => ["stock", "inventaire"],
//
//                        ],
//
//                    ]
//
//                ],
//                [
//                    "title" => "Degat",
//                    "key" => "degat",
//                    "routes" => ["degat.index"],
//                    "with" => ["stock"],
//                    "children" => [
//                        [
//                            "title" => "Enregistrement",
//                            "key" => "degat.store",
//                            "routes" => ["degat.store"],
//                            "with" => ["stock", "degat"],
//
//                        ],
//                        [
//                            "title" => "Modification",
//                            "key" => "degat.update",
//                            "routes" => ["degat.update"],
//                            "with" => ["stock", "degat"],
//
//                        ],
//                        [
//                            "title" => "Suppression",
//                            "key" => "degat.destroy",
//                            "routes" => ["degat.destroy"],
//                            "with" => ["stock", "degat"],
//
//                        ],
//
//                    ]
//
//                ],
//
//            ]
//        ],
//        [
//            "title" => "Congés & Planning",
//            "key" => "conge",
//            "disableCheckbox" => true,
//            "checked" => true,
//            "routes" => [],
//            "children" => [
//                [
//                    "title" => "Calendrier de congé",
//                    "key" => "planningconge",
//                    "routes" => ["demandeConge.planning", "demandeConge.index", "demandeConge.create", "demandeConge.edit", "etatCongetermine", "etatCongeretard", "demandeConge.historiquedeconge"],
//                    "with" => ["conge"],
//                    "children" => [
//                        [
//                            "title" => "Enregistrement",
//                            "key" => "demandeConge.store",
//                            "routes" => ["demandeConge.store"],
//                            "with" => ["conge", "planningconge"],
//                        ],
//                        [
//                            "title" => "Modification",
//                            "key" => "demandeConge.update",
//                            "routes" => ["demandeConge.update"],
//                            "with" => ["conge", "planningconge"],
//                        ],
//                        [
//                            "title" => "Suppression",
//                            "key" => "demandeConge.destroy",
//                            "routes" => ["demandeConge.destroy"],
//                            "with" => ["conge", "planningconge"],
//                        ],
//                        [
//                            "title" => "Validation",
//                            "key" => "demandeConge.validation",
//                            "routes" => ["demandeConge.validation"],
//                            "with" => ["conge", "planningconge"],
//                        ],
//                    ]
//                ],
//                [
//                    "title" => "Liste de congé",
//                    "key" => "listedemandeconge",
//                    "routes" => ["demandeConge.index"],
//                    "with" => ["conge"],
//                ],
//                [
//                    "title" => "Historique de congé",
//                    "key" => "historiquedeconge",
//                    "routes" => ["demandeConge.historiquedeconge"],
//                    "with" => ["conge"],
//                ],
//            ]
//        ],

        [
            "title" => "Contrôle",
            "key" => "controle",
            "disableCheckbox" => true,
            "checked" => true,
            "routes" => [],
            "children" => [
                [
                    "title" => "Controle de présence",
                    "key" => "controle_presence",
                    "routes" => ["controle_presence.index"],
                    "with" => ["controle"],
                ],
                [
                    "title" => "Travailleur par affectation",
                    "key" => "controle_travailleur",
                    "routes" => ["controle_travailleur.index"],
                    "with" => ["controle"],
                ],
            ]
        ],
        [
            "title" => "Utilisateurs",
            "key" => "user",
            "disableCheckbox" => true,
            "checked" => true,
            "routes" => [],
            "children" => [
                [
                    "title" => "Listes utilisateurs",
                    "key" => "users",
                    "routes" => ["users.index", "users.create"],
                    "with" => ["user"],
                    "children" => [
                        [
                            "title" => "Modification",
                            "key" => "users.update",
                            "routes" => ["users.update"],
                            "with" => ["user", "users"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "users.destroy",
                            "routes" => ["users.destroy"],
                            "with" => ["user", "users"],
                        ],
                    ]

                ],
                [
                    "title" => "Privileges",
                    "key" => "guser",
                    "routes" => ["guser.index", "guser.show"],
                    "with" => ["user"],
                    "children" => [
                        [
                            "title" => "Enregistrement",
                            "key" => "guser.store",
                            "routes" => ["guser.store"],
                            "with" => ["user", "guser"],
                        ],
                        [
                            "title" => "Modification",
                            "key" => "guser.update",
                            "routes" => ["guser.update"],
                            "with" => ["user", "guser"],
                        ],
                        [
                            "title" => "Suppression",
                            "key" => "guser.destroy",
                            "routes" => ["guser.destroy"],
                            "with" => ["user", "guser"],
                        ],
                    ]
                ],

            ]
        ],
        [
            "title" => "Historiques",
            "key" => "historique",
            "routes" => [],
            "disableCheckbox" => true,
            "checked" => true,
            "children" => [
                [
                    "title" => "Historique d'utilisateurs",
                    "key" => "log",
                    "routes" => ["activity-logs.index"],
                    "with" => ["historique"],
                ],
//                        [
//                            "title" => "Modification",
//                            "key" => "guser.update",
//                            "routes" => ["guser.update"],
//                            "with" => ["user", "guser"],
//                        ],
//                        [
//                            "title" => "Suppression",
//                            "key" => "guser.destroy",
//                            "routes" => ["guser.destroy"],
//                            "with" => ["user", "guser"],
//                        ],
            ]
        ],

    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

}
