<?php

namespace App\Utils;

class FormatToCalendarData
{
    /**
     * Formate les tâches pour les adapter au format attendu par le calendrier (ex: FullCalendar).
     * Chaque tâche est transformée en un événement avec les propriétés nécessaires pour l'affichage dans le calendrier.
     * @param $taches
     * @return mixed[]
     */
    public static function format($taches)
    {
        return collect($taches)->map(function ($tache) {
            // On extrait les noms des responsables
            $responsablesNoms = collect($tache['responsables'] ?? [])
                ->pluck('nom')
                ->implode(', ');
            return [
                'id'    => $tache['id'],
                'title' => $tache['titre_tache'],
                'start' => $tache['date_debut_tache'],
                'end'   => $tache['date_echeance'],
                'backgroundColor' => $tache['statut']['couleur'] ?? '#3788d8',
                'borderColor'     => $tache['statut']['couleur'] ?? '#3788d8',
                'extendedProps' => [
                    'description'  => $tache['description_tache'],
                    'responsables' => $responsablesNoms ?: 'Non assigné',
                    'statut_libelle' => $tache['statut']['libelle'] ?? 'Inconnu',
                ],
            ];
        })->toArray();
    }

    /**
     * Formate les éléments de l'agenda pour les adapter au format attendu par le calendrier.
     * Chaque élément de l'agenda est transformé en un événement avec les propriétés nécessaires pour l'affichage dans le calendrier.
     * @param $agenda
     * @return mixed[]
     */
    public static function formatAgenda($agenda)
    {
        return collect($agenda)->map(function ($item) {
            return [
                'id'    => $item['id'],
                'title' => $item['titre'],
                'start' => $item['date_debut_agenda'],
                'end'   => $item['date_fin_agenda'],
                'agenda_id' => $item['id'],
                'is_agenda' => true,
                'backgroundColor' => $item['bg_color'],
                'borderColor'     => $item['bg_color'],
                'extendedProps' => [
                    'description'  => $item['description'] ?? '',
                    'type'         => 'agenda',
                ],
            ];
        })->toArray();
    }
}