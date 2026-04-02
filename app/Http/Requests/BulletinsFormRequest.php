<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulletinsFormRequest extends FormRequest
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
            'Table des bulletins scolaires' => $isRequired.'string',
			'id' => $isRequired.'string',
			'eleve_id' => $isRequired.'string',
			'periode_id' => $isRequired.'string',
			'pourcentage_general_id' => $isRequired.'string',
			'numero_bulletin' => $isRequired.'string',
			'date_edition' => $isRequired.'string',
			'edition_par' => $isRequired.'string',
			'valide_par' => $isRequired.'string',
			'date_validation' => $isRequired.'string',
			'statut' => $isRequired.'string',
			'chemin_fichier' => $isRequired.'string',
			'code_securite' => $isRequired.'string',
			'observations_directeur' => $isRequired.'string',
			'observations_parents' => $isRequired.'string',
			'signature_parents' => $isRequired.'string',
			'date_signature_parents' => $isRequired.'string',
			'impressions' => $isRequired.'string'
			
        ];
    }
    public function prepareForValidation()
    {
        $this->merge([
            
        ]);
    }
}