<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnseignantFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'nom_complet' => 'required|string|max:255',
            'sexe' => 'required|in:M,F',
            'date_naissance' => 'nullable|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'nationalite' => 'nullable|string|max:100',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100|unique:enseignants,email',
            'adresse' => 'nullable|string',
            'contact_urgence_nom' => 'nullable|string|max:255',
            'contact_urgence_tel' => 'nullable|string|max:20',
            'matricule' => 'nullable|string|max:50|unique:enseignants,matricule',
            'diplome' => 'nullable|string|max:100',
            'specialite' => 'nullable|string|max:100',
            'date_embauche' => 'nullable|date',
            'type_contrat' => 'nullable|string|in:CDI,CDD,Vacataire,Stagiaire',
            'salaire_base' => 'nullable|numeric|min:0',
            'devise_id' => 'nullable|exists:devises,id',
            'etablissement_id' => 'nullable|exists:etablissements,id',
            'annee_scolaire_id' => 'nullable|exists:annees_scolaires,id',
            'mode_paiement' => 'nullable|string|max:50',
            'observations' => 'nullable|string',
            'photo_url' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        // Pour la mise à jour, ignorer l'email et matricule de l'enseignant actuel
        if ($this->route('enseignant')) {
            $enseignant = $this->route('enseignant');
            $rules['email'] = 'nullable|email|max:100|unique:enseignants,email,' . $enseignant->id;
            $rules['matricule'] = 'nullable|string|max:50|unique:enseignants,matricule,' . $enseignant->id;
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nom_complet.required' => 'Le nom complet est obligatoire.',
            'sexe.required' => 'Le sexe est obligatoire.',
            'sexe.in' => 'Le sexe doit être M ou F.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'matricule.unique' => 'Ce matricule est déjà utilisé.',
            'photo_url.image' => 'Le fichier doit être une image.',
            'photo_url.mimes' => 'L\'image doit être au format jpeg, png, jpg ou gif.',
            'photo_url.max' => 'L\'image ne doit pas dépasser 2 Mo.',
        ];
    }
}