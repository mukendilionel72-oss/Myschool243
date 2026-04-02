<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EtablissementsFormRequest extends FormRequest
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
			'sigle' => $isRequired.'string',
			'type' => $isRequired.'string',
			'adresse' => $isRequired.'string',
			'commune' => $isRequired.'string',
			'quartier' => $isRequired.'string',
			'telephone' => $isRequired.'string',
			'email' => $isRequired.'email',
			'directeur_id' => $isRequired.'string',
			'date_creation_etablissement' => $isRequired.'string',
			'numero_agrement' => $isRequired.'string',
			'devise_base_id' => $isRequired.'string',
			'imageUrl' => $isRequired.'image|mimes:webp,jpeg,png,jpg,gif|max:2048',
			'cachetUrl' => $isRequired.'string',
			'imageUrls' => $isRequired.'array|max:5',
			'imageUrls.*' => 'image|mimes:webp,jpeg,png,jpg,gif|max:2048',
			'actif' => $isRequired.'string',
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