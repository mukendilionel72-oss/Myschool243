<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Enseignant_absencesFormRequest extends FormRequest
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
        $isRequired = request()->isMethod("POST") ?"required|": "";
        return [
            //
            'id' => $isRequired.'string',
			'enseignant_id' => $isRequired.'string',
			'type_absence' => $isRequired.'string',
			'date_absence' => $isRequired.'string',
			'heure_debut' => $isRequired.'string',
			'heure_fin' => $isRequired.'string',
			'duree_heures' => $isRequired.'string',
			'motif' => $isRequired.'string',
			'justifiee' => $isRequired.'string',
			'document_justificatif_url' => $isRequired.'string',
			'date_justification' => $isRequired.'string',
			'cours_ids' => $isRequired.'string',
			'retenue_salaire' => $isRequired.'string',
			'montant_retenu' => $isRequired.'string',
			'devise_id' => $isRequired.'string',
			'pourcentage_retenu' => $isRequired.'string',
			'remplacement_assure' => $isRequired.'string',
			'remplacant_id' => $isRequired.'string',
			'saisie_par' => $isRequired.'string',
			'valide_par' => $isRequired.'string',
			'date_saisie' => $isRequired.'string',
			'date_validation' => $isRequired.'string',
			'statut' => $isRequired.'string',
			'annee_scolaire_id' => $isRequired.'string',
			'periode_id' => $isRequired.'string',
			'created_at' => $isRequired.'string',
			'updated_at' => $isRequired.'string'
			
        ];
    }
    public function prepareForValidation()
    {
        $this->merge([
            
        ]);
    }
}