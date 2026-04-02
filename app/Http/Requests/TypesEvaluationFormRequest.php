<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TypesEvaluationFormRequest extends FormRequest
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
        $isRequired = request()->isMethod("POST") ? "required|" : "";
        
        return [
            'code' => $isRequired . 'string|max:20|unique:types_evaluation,code' . ($this->typeEvaluation ? ',' . $this->typeEvaluation->id : ''),
            'nom' => $isRequired . 'string|max:50',
            'ponderation' => $isRequired . 'numeric|min:0|max:100',
            'coefficient' => 'nullable|numeric|min:0.01|max:10',
            'est_obligatoire' => 'nullable|boolean',
            'ordre_calcul' => 'nullable|integer|min:0',
            'afficher_sur_bulletin' => 'nullable|boolean',
            'categorie' => $isRequired . 'string|in:interrogation,devoir,examen,participation,autre',
            'etablissement_id' => $isRequired . 'exists:etablissements,id',
            'annee_scolaire_id' => $isRequired . 'exists:annees_scolaires,id',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Le code est obligatoire.',
            'code.unique' => 'Ce code existe déjà.',
            'nom.required' => 'Le nom est obligatoire.',
            'ponderation.required' => 'La pondération est obligatoire.',
            'ponderation.numeric' => 'La pondération doit être un nombre.',
            'ponderation.min' => 'La pondération ne peut pas être négative.',
            'ponderation.max' => 'La pondération ne peut pas dépasser 100.',
            'categorie.in' => 'La catégorie sélectionnée n\'est pas valide.',
            'etablissement_id.exists' => 'L\'établissement sélectionné n\'existe pas.',
            'annee_scolaire_id.exists' => 'L\'année scolaire sélectionnée n\'existe pas.',
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'est_obligatoire' => $this->boolean('est_obligatoire'),
            'afficher_sur_bulletin' => $this->boolean('afficher_sur_bulletin'),
            'ponderation' => floatval(str_replace(',', '.', $this->ponderation)),
            'coefficient' => $this->coefficient ? floatval(str_replace(',', '.', $this->coefficient)) : 1.00,
            'ordre_calcul' => $this->ordre_calcul ? intval($this->ordre_calcul) : 0,
        ]);
    }
}