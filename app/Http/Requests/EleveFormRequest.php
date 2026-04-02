<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EleveFormRequest extends FormRequest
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
			'matricule' => $isRequired.'string',
			'inscription_id' => $isRequired.'string',
			'date_entree' => $isRequired.'string',
			'regime' => $isRequired.'string',
			'statut_eleve' => $isRequired.'string',
			'informations_medicales' => $isRequired.'string',
			'groupe_sanguin' => $isRequired.'string',
			'allergies' => $isRequired.'string',
			'certificatMedicalUrl' => $isRequired.'string',
			'acteNaissanceUrl' => $isRequired.'string',
			'dernier_bulletin_url' => $isRequired.'string',
			'imageUrls' => $isRequired.'array|max:5',
			'imageUrls.*' => 'image|mimes:webp,jpeg,png,jpg,gif|max:2048',
			'contact_urgence_nom' => $isRequired.'string',
			'contact_urgence_telephone' => $isRequired.'string',
			'annee_inscription_id' => $isRequired.'string',
			'date_creation' => $isRequired.'string',
			'date_modification' => $isRequired.'string',
			'classe_actuelle_id' => $isRequired.'string'
			
        ];
    }
    public function prepareForValidation()
    {
        $this->merge([
            
        ]);
    }
}