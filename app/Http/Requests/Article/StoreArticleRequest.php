<?php

namespace App\Http\Requests\Article;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // ===== ARTICLE =====
            'nom_article' => [
                'required',
                'string',
                Rule::unique('articles')->whereNull('deleted_at'),
            ],

            'type_article' => [
                'required',
                'string',
                Rule::in(['Equipement', 'Fourniture']),
            ],

            'categorie' => [
                'required',
                'string',
            ],

            'unite_mesure' => [
                'nullable',
                'string',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            // ===== EQUIPEMENT (conditionnel) =====
            // ===== EQUIPEMENT (conditionnel) =====
            'numero_serie' => [
                'nullable',
                'required_if:type_article,Equipement',
                'string',
                Rule::unique('article_equipements')->whereNull('deleted_at'),
            ],

            'modele' => [
                'nullable',
                'required_if:type_article,Equipement',
                'string',
            ],

            'fournisseur' => [
                'nullable',
                'required_if:type_article,Equipement',
                'string',
            ],

            'date_achat' => [
                'nullable',
                'required_if:type_article,Equipement',
                'date',
            ],

            'fin_garantie' => [
                'nullable',
                'required_if:type_article,Equipement',
                'date',
                'after_or_equal:date_achat',
            ],

            'statut_equipement' => [
                'nullable',
                'required_if:type_article,Equipement',
                Rule::in([
                    'disponible',
                    'En utilisation',
                    'En maintenance',
                    'Hors service'
                ]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            // ===== ARTICLE =====
            'nom_article.required' => 'Le nom de l’article est obligatoire.',
            'nom_article.unique'   => 'Ce nom d’article existe déjà.',

            'type_article.required' => 'Le type d’article est obligatoire.',
            'type_article.in'       => 'Le type d’article est invalide.',

            'categorie.required' => 'La catégorie est obligatoire.',

            // ===== EQUIPEMENT =====
            'numero_serie.required_if' => 'Le numéro de série est obligatoire pour un équipement.',
            'numero_serie.unique'      => 'Ce numéro de série existe déjà.',

            'modele.required_if' => 'Le modèle est obligatoire pour un équipement.',

            'fournisseur.required_if' => 'Le fournisseur est obligatoire pour un équipement.',

            'date_achat.required_if' => 'La date d’achat est obligatoire pour un équipement.',
            'date_achat.date'        => 'La date d’achat est invalide.',

            'fin_garantie.required_if' => 'La fin de garantie est obligatoire pour un équipement.',
            'fin_garantie.date'        => 'La date de fin de garantie est invalide.',
            'fin_garantie.after_or_equal' =>
                'La fin de garantie doit être postérieure ou égale à la date d’achat.',

            'statut_equipement.required_if' =>
                'Le statut de l’équipement est obligatoire.',
            'statut_equipement.in' =>
                'Le statut de l’équipement est invalide.',
        ];
    }
}