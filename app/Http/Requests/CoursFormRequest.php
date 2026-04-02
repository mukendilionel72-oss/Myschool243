<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CoursFormRequest extends FormRequest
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
			'classe_id' => $isRequired.'string',
			'matiere_id' => $isRequired.'string',
			'enseignant_id' => $isRequired.'string',
			'jour_semaine' => $isRequired.'string',
			'heure_debut' => $isRequired.'string',
			'heure_fin' => $isRequired.'string',
			'salle' => $isRequired.'string',
			'annee_scolaire_id' => $isRequired.'string',
			'statut' => $isRequired.'string',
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