<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClassesFormRequest extends FormRequest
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
			'nom' => $isRequired.'string',
			'code_classe' => $isRequired.'string',
			'niveau_id' => $isRequired.'string',
			'sous_niveau' => $isRequired.'string',
			'section' => $isRequired.'string',
			'etablissement_id' => $isRequired.'string',
			'annee_scolaire_id' => $isRequired.'string',
			'effectif_max' => $isRequired.'string',
			'active' => $isRequired.'string',
			'date_creation' => $isRequired.'string',
			'date_modification' => $isRequired.'string'
			
        ];
    }
    public function prepareForValidation()
    {
        $this->merge([
            
        ]);
    }
}