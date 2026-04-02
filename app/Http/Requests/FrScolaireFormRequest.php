<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class FrScolaireFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isRequired = request()->isMethod("POST") ? "required|" : "sometimes|";
        
        $rules = [
            'designation' => $isRequired . 'string|max:100',
            'description' => 'nullable|string',
            'montant' => $isRequired . 'numeric|min:0|max:999999999.99',
            'devise_id' => 'nullable|integer|exists:devises,id',
            'type' => 'nullable|string|in:mensuel,trimestriel,annuel,journalier,ponctuel',
            'obligatoire' => 'nullable|boolean',
            'classe_id' => 'nullable|integer|exists:classes,id',
            'type_tranche' => 'nullable|string|in:unique,tranche1,tranche2,tranche3,tranche4,tranche5,tranche6,tranche7,tranche8,tranche9,tranche10',
            'date_debut_tranche' => 'nullable|date|required_if:type_tranche,!=,unique|required_with:date_fin_tranche',
            'date_fin_tranche' => 'nullable|date|after_or_equal:date_debut_tranche|required_if:type_tranche,!=,unique|required_with:date_debut_tranche',
            'ordre_tranche' => 'nullable|integer|min:1|max:10|required_if:type_tranche,!=,unique',
            'annee_scolaire_id' => $isRequired . 'integer|exists:annees_scolaires,id',
            'date_limite' => 'nullable|date',
            'actif' => 'nullable|boolean',
            'etablissement_id' => $isRequired . 'integer|exists:etablissements,id',
        ];

        // Règle conditionnelle pour les frais uniques
        if ($this->input('type_tranche') === 'unique') {
            $rules['date_debut_tranche'] = 'nullable|prohibited';
            $rules['date_fin_tranche'] = 'nullable|prohibited';
            $rules['ordre_tranche'] = 'nullable|prohibited';
        }

        // Règle pour s'assurer que la date limite est cohérente
        if ($this->input('type_tranche') !== 'unique' && $this->input('date_limite') && $this->input('date_fin_tranche')) {
            $rules['date_limite'] = 'nullable|date|before_or_equal:date_fin_tranche';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            // Messages pour designation
            'designation.required' => 'La désignation du frais est obligatoire.',
            'designation.string' => 'La désignation doit être une chaîne de caractères.',
            'designation.max' => 'La désignation ne peut pas dépasser 100 caractères.',

            // Messages pour montant
            'montant.required' => 'Le montant est obligatoire.',
            'montant.numeric' => 'Le montant doit être un nombre.',
            'montant.min' => 'Le montant ne peut pas être négatif.',
            'montant.max' => 'Le montant est trop élevé.',

            // Messages pour devise
            'devise_id.exists' => 'La devise sélectionnée n\'existe pas.',

            // Messages pour type
            'type.in' => 'Le type doit être: mensuel, trimestriel, annuel, journalier ou ponctuel.',

            // Messages pour classe
            'classe_id.exists' => 'La classe sélectionnée n\'existe pas.',

            // Messages pour type_tranche
            'type_tranche.in' => 'Le type de tranche doit être: unique, tranche1, tranche2, tranche3, tranche4, tranche5, tranche6, tranche7, tranche8, tranche9 ou tranche10.',

            // Messages pour dates de tranche
            'date_debut_tranche.required_if' => 'La date de début est obligatoire pour une tranche.',
            'date_debut_tranche.date' => 'La date de début doit être une date valide.',
            'date_debut_tranche.required_with' => 'La date de début est obligatoire avec la date de fin.',
            'date_debut_tranche.prohibited' => 'La date de début ne doit pas être fournie pour un frais unique.',

            'date_fin_tranche.required_if' => 'La date de fin est obligatoire pour une tranche.',
            'date_fin_tranche.date' => 'La date de fin doit être une date valide.',
            'date_fin_tranche.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
            'date_fin_tranche.required_with' => 'La date de fin est obligatoire avec la date de début.',
            'date_fin_tranche.prohibited' => 'La date de fin ne doit pas être fournie pour un frais unique.',

            // Messages pour ordre_tranche
            'ordre_tranche.required_if' => 'L\'ordre de la tranche est obligatoire.',
            'ordre_tranche.integer' => 'L\'ordre de la tranche doit être un nombre entier.',
            'ordre_tranche.min' => 'L\'ordre de la tranche doit être au minimum 1.',
            'ordre_tranche.max' => 'L\'ordre de la tranche doit être au maximum 10.',
            'ordre_tranche.prohibited' => 'L\'ordre ne doit pas être fourni pour un frais unique.',

            // Messages pour année scolaire
            'annee_scolaire_id.required' => 'L\'année scolaire est obligatoire.',
            'annee_scolaire_id.exists' => 'L\'année scolaire sélectionnée n\'existe pas.',

            // Messages pour date limite
            'date_limite.date' => 'La date limite doit être une date valide.',
            'date_limite.before_or_equal' => 'La date limite doit être antérieure ou égale à la date de fin de la tranche.',

            // Messages pour établissement
            'etablissement_id.required' => 'L\'établissement est obligatoire.',
            'etablissement_id.exists' => 'L\'établissement sélectionné n\'existe pas.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes(): array
    {
        return [
            'designation' => 'désignation',
            'description' => 'description',
            'montant' => 'montant',
            'devise_id' => 'devise',
            'type' => 'type',
            'obligatoire' => 'obligatoire',
            'classe_id' => 'classe',
            'type_tranche' => 'type de tranche',
            'date_debut_tranche' => 'date de début',
            'date_fin_tranche' => 'date de fin',
            'ordre_tranche' => 'ordre de la tranche',
            'annee_scolaire_id' => 'année scolaire',
            'date_limite' => 'date limite',
            'actif' => 'actif',
            'etablissement_id' => 'établissement',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    public function prepareForValidation()
    {
        // Convertir les valeurs booléennes
        if ($this->has('obligatoire')) {
            $this->merge([
                'obligatoire' => filter_var($this->obligatoire, FILTER_VALIDATE_BOOLEAN)
            ]);
        }

        if ($this->has('actif')) {
            $this->merge([
                'actif' => filter_var($this->actif, FILTER_VALIDATE_BOOLEAN)
            ]);
        }

        // Nettoyer les champs vides
        $fields = ['description', 'type', 'classe_id', 'type_tranche', 'date_debut_tranche', 'date_fin_tranche', 'ordre_tranche', 'date_limite'];
        foreach ($fields as $field) {
            if ($this->has($field) && empty($this->$field)) {
                $this->merge([$field => null]);
            }
        }

        // Si type_tranche est 'unique', on force la suppression des données de tranche
        if ($this->input('type_tranche') === 'unique') {
            $this->merge([
                'date_debut_tranche' => null,
                'date_fin_tranche' => null,
                'ordre_tranche' => null
            ]);
        }

        // Si c'est une tranche, on vérifie l'ordre
        if ($this->input('type_tranche') && $this->input('type_tranche') !== 'unique') {
            $trancheNumber = (int) substr($this->input('type_tranche'), -1);
            
            // Si ordre_tranche n'est pas fourni, on le définit automatiquement
            if (!$this->has('ordre_tranche') || empty($this->ordre_tranche)) {
                $this->merge([
                    'ordre_tranche' => $trancheNumber
                ]);
            }
        }

        // Log pour le débogage (optionnel)
        if (config('app.debug')) {
            Log::info('FrScolaireFormRequest validation', [
                'method' => $this->method(),
                'data' => $this->all()
            ]);
        }
    }

    /**
     * Handle a passed validation attempt.
     */
    protected function passedValidation()
    {
        // Nettoyer les données après validation
        $this->replace($this->sanitize());
    }

    /**
     * Sanitize the input data.
     *
     * @return array
     */
    protected function sanitize(): array
    {
        $data = $this->all();

        // Nettoyer designation (supprimer les espaces multiples)
        if (isset($data['designation'])) {
            $data['designation'] = preg_replace('/\s+/', ' ', trim($data['designation']));
        }

        // Nettoyer description (supprimer les espaces multiples, garder le formatage)
        if (isset($data['description'])) {
            $data['description'] = trim($data['description']);
        }

        // Formater montant
        if (isset($data['montant'])) {
            // Remplacer les virgules par des points
            $data['montant'] = str_replace(',', '.', $data['montant']);
        }

        return $data;
    }
}