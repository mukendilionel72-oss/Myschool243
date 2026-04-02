<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class NotesFormRequest extends FormRequest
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
            'eleve_id' => $isRequired . 'exists:eleves,id',
            'cours_id' => $isRequired . 'exists:cours,id',
            'type_evaluation_id' => $isRequired . 'exists:types_evaluation,id',
            'periode_id' => $isRequired . 'exists:periodes_scolaires,id',
            'valeur' => $isRequired . 'numeric|min:0',
            'valeur_sur' => 'nullable|numeric|min:0',
            'coefficient' => 'nullable|numeric|min:0.01|max:10',
            'date_evaluation' => 'nullable|date',
            'date_saisie' => 'nullable|date',
            'saisie_par' => 'nullable|exists:personnes,id',
            'modifier_par' => 'nullable|exists:personnes,id',
            'date_modification' => 'nullable|date',
            'remarque' => 'nullable|string|max:500',
            'statut' => 'nullable|string|in:brouillon,valide,corrige,annule',
        ];
    }

    public function messages(): array
    {
        return [
            'eleve_id.required' => 'L\'élève est obligatoire.',
            'eleve_id.exists' => 'L\'élève sélectionné n\'existe pas.',
            'cours_id.required' => 'Le cours est obligatoire.',
            'cours_id.exists' => 'Le cours sélectionné n\'existe pas.',
            'type_evaluation_id.required' => 'Le type d\'évaluation est obligatoire.',
            'type_evaluation_id.exists' => 'Le type d\'évaluation sélectionné n\'existe pas.',
            'periode_id.required' => 'La période est obligatoire.',
            'periode_id.exists' => 'La période sélectionnée n\'existe pas.',
            'valeur.required' => 'La valeur de la note est obligatoire.',
            'valeur.numeric' => 'La note doit être un nombre.',
            'valeur.min' => 'La note ne peut pas être négative.',
            'valeur_sur.numeric' => 'La valeur sur doit être un nombre.',
            'valeur_sur.min' => 'La valeur sur ne peut pas être négative.',
            'date_evaluation.date' => 'La date d\'évaluation doit être une date valide.',
            'statut.in' => 'Le statut sélectionné n\'est pas valide.',
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'valeur' => floatval(str_replace(',', '.', $this->valeur)),
            'valeur_sur' => $this->valeur_sur ? floatval(str_replace(',', '.', $this->valeur_sur)) : 100,
            'coefficient' => $this->coefficient ? floatval(str_replace(',', '.', $this->coefficient)) : 1.00,
            'date_evaluation' => $this->date_evaluation ?: now()->format('Y-m-d'),
            'date_saisie' => $this->date_saisie ?: now()->format('Y-m-d H:i:s'),
            'statut' => $this->statut ?: 'brouillon',
        ]);
        
        // Correction ici : utiliser Auth::check() au lieu de auth()->check()
        if (request()->isMethod("POST") && Auth::check()) {
            $this->merge([
                'saisie_par' => Auth::id(),
            ]);
        }
    }
}