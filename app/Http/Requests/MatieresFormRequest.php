<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MatieresFormRequest extends FormRequest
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
			'code' => $isRequired.'string',
			'nom' => $isRequired.'string',
			'coefficient' => $isRequired.'string',
			'volume_horaire_semaine' => $isRequired.'string',
			'type' => $isRequired.'string',
			'niveau_id' => $isRequired.'string',
			'etablissement_id' => $isRequired.'string',
			'annee_scolaire_id' => $isRequired.'string',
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