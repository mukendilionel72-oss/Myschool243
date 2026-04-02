<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PaiementFormRequest extends FormRequest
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
            'eleve_id' => $isRequired . 'integer|exists:eleves,id',
            'frais_id' => 'nullable|integer|exists:frscolaire,id',
            'montant_paye' => $isRequired . 'numeric|min:1|max:999999999.99',
            'reste_a_payer' => 'nullable|numeric|min:0|max:999999999.99',
            'devise_id' => $isRequired . 'integer|exists:devises,id',
            'date_paiement' => 'nullable|date',
            'statut' => 'nullable|string|in:complet,partiel,annule,en_retard',
            'motif' => 'nullable|string|max:255',
            'annee_scolaire_id' => $isRequired . 'integer|exists:annees_scolaires,id',
            'etablissement_id' => $isRequired . 'integer|exists:etablissements,id',
        ];

        // Règle conditionnelle : si frais_id est fourni, vérifier la cohérence
        if ($this->input('frais_id')) {
            $rules['devise_id'][] = Rule::exists('frscolaire', 'devise_id')->where(function ($query) {
                $query->where('id', $this->input('frais_id'));
            });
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
            // Messages pour eleve_id
            'eleve_id.required' => 'L\'élève est obligatoire.',
            'eleve_id.integer' => 'L\'ID de l\'élève doit être un nombre entier.',
            'eleve_id.exists' => 'L\'élève sélectionné n\'existe pas.',

            // Messages pour frais_id
            'frais_id.exists' => 'Le frais sélectionné n\'existe pas.',

            // Messages pour montant_paye
            'montant_paye.required' => 'Le montant payé est obligatoire.',
            'montant_paye.numeric' => 'Le montant doit être un nombre.',
            'montant_paye.min' => 'Le montant doit être au moins 1.',
            'montant_paye.max' => 'Le montant est trop élevé.',

            // Messages pour reste_a_payer
            'reste_a_payer.numeric' => 'Le reste à payer doit être un nombre.',
            'reste_a_payer.min' => 'Le reste à payer ne peut pas être négatif.',

            // Messages pour devise_id
            'devise_id.required' => 'La devise est obligatoire.',
            'devise_id.integer' => 'L\'ID de la devise doit être un nombre entier.',
            'devise_id.exists' => 'La devise sélectionnée n\'existe pas.',

            // Messages pour date_paiement
            'date_paiement.date' => 'La date de paiement doit être une date valide.',

            // Messages pour statut
            'statut.in' => 'Le statut doit être: complet, partiel, annulé ou en retard.',

            // Messages pour motif
            'motif.max' => 'Le motif ne peut pas dépasser 255 caractères.',

            // Messages pour année scolaire
            'annee_scolaire_id.required' => 'L\'année scolaire est obligatoire.',
            'annee_scolaire_id.integer' => 'L\'ID de l\'année scolaire doit être un nombre entier.',
            'annee_scolaire_id.exists' => 'L\'année scolaire sélectionnée n\'existe pas.',

            // Messages pour établissement
            'etablissement_id.required' => 'L\'établissement est obligatoire.',
            'etablissement_id.integer' => 'L\'ID de l\'établissement doit être un nombre entier.',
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
            'eleve_id' => 'élève',
            'frais_id' => 'frais',
            'montant_paye' => 'montant payé',
            'reste_a_payer' => 'reste à payer',
            'devise_id' => 'devise',
            'date_paiement' => 'date de paiement',
            'statut' => 'statut',
            'motif' => 'motif',
            'annee_scolaire_id' => 'année scolaire',
            'etablissement_id' => 'établissement',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    public function prepareForValidation()
    {
        $data = [];

        // Convertir les valeurs numériques
        if ($this->has('montant_paye')) {
            $data['montant_paye'] = str_replace(',', '.', $this->montant_paye);
        }

        if ($this->has('reste_a_payer')) {
            $data['reste_a_payer'] = $this->reste_a_payer ? str_replace(',', '.', $this->reste_a_payer) : null;
        }

        // Définir la date de paiement par défaut si non fournie
        if (!$this->has('date_paiement') || empty($this->date_paiement)) {
            $data['date_paiement'] = now();
        }

        // Définir le statut par défaut si non fourni
        if (!$this->has('statut') || empty($this->statut)) {
            $data['statut'] = 'complet';
        }

        // Nettoyer le motif
        if ($this->has('motif')) {
            $data['motif'] = trim($this->motif);
        }

        if (!empty($data)) {
            $this->merge($data);
        }

        // Log pour le débogage
        if (config('app.debug')) {
            Log::info('PaiementFormRequest validation', [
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

        // Nettoyer le motif
        if (isset($data['motif'])) {
            $data['motif'] = strip_tags(trim($data['motif']));
        }

        // Formater les montants
        foreach (['montant_paye', 'reste_a_payer'] as $field) {
            if (isset($data[$field])) {
                $data[$field] = (float) $data[$field];
            }
        }

        return $data;
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Vérification supplémentaire : le montant payé ne doit pas dépasser le montant du frais
            if ($this->input('frais_id') && $this->input('montant_paye')) {
                $frais = \App\Models\FrScolaire::find($this->input('frais_id'));
                if ($frais) {
                    $totalPaye = \App\Models\Paiement::where('eleve_id', $this->input('eleve_id'))
                        ->where('frais_id', $this->input('frais_id'))
                        ->where('statut', '!=', 'annule')
                        ->sum('montant_paye');
                    
                    $nouveauTotal = $totalPaye + $this->input('montant_paye');
                    
                    if ($nouveauTotal > $frais->montant) {
                        $validator->errors()->add(
                            'montant_paye',
                            "Le montant total payé ($nouveauTotal) ne peut pas dépasser le montant du frais ({$frais->montant})."
                        );
                    }
                }
            }

            // Vérification : la devise doit correspondre à celle du frais
            if ($this->input('frais_id') && $this->input('devise_id')) {
                $frais = \App\Models\FrScolaire::with('devise')->find($this->input('frais_id'));
                if ($frais && $frais->devise_id != $this->input('devise_id')) {
                    $validator->errors()->add(
                        'devise_id',
                        "La devise du paiement ({$this->input('devise_id')}) ne correspond pas à celle du frais ({$frais->devise_id} - {$frais->devise->code})."
                    );
                }
            }
        });
    }
}