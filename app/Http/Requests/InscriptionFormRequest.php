<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InscriptionFormRequest extends FormRequest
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
        $isRequired = $this->isMethod("POST") ? "required|" : "nullable|";
        
        return [
            // Informations de l'élève
            'nom_complet' => $isRequired . 'string|max:200',
            'lieu_naissance' => $isRequired . 'string|max:100',
            'date_naissance' => $isRequired . 'date',
            'sexe' => $isRequired . 'string|in:M,F',
            'nationalite' => 'nullable|string|max:50',
            'adresse' => 'nullable|string|max:255',
            'telephone_urgence' => 'nullable|string|max:20',
            
            // Scolarité
            'classe_sollicitee' => $isRequired . 'string|max:50',
            'ecole_provenance' => 'nullable|string|max:100',
            'classe_provenance' => 'nullable|string|max:50',
            'pourcentage_provenance' => 'nullable|numeric|min:0|max:100',
            
            // Santé
            'informations_sante' => 'nullable|string|max:500',
            'informations_alimentation' => 'nullable|string|max:500',
            
            // Informations du parent/demandeur
            'demandeur_nom_complet' => $isRequired . 'string|max:200',
            'demandeur_telephone' => $isRequired . 'string|max:20',
            'demandeur_email' => 'nullable|email|max:100',
            'demandeur_lien_legal' => $isRequired . 'string|in:pere,mere,tuteur',
            'demandeur_profession' => 'nullable|string|max:100',
            
            // Informations administratives
            'statut_inscription' => 'nullable|string|in:nouvelle,en_traitement,test_programme,test_passe,admis,non_admis,frais_payes,inscription_validee,desistee,abandonnee,refusee,annulee',
            'matricule' => 'nullable|string|max:50',
            'raison_statut' => 'nullable|string|max:500',
            'date_changement_statut' => 'nullable|date',
            'annee_scolaire_id' => $isRequired . 'exists:annees_scolaires,id',
            'etablissement_id' => $isRequired . 'exists:etablissements,id',
            'parent_id' => 'nullable|exists:personnes,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nom_complet.required' => 'Le nom complet de l\'élève est requis',
            'nom_complet.string' => 'Le nom complet doit être une chaîne de caractères',
            'nom_complet.max' => 'Le nom complet ne doit pas dépasser 200 caractères',
            
            'date_naissance.required' => 'La date de naissance est requise',
            'date_naissance.date' => 'La date de naissance doit être une date valide',
            
            'sexe.required' => 'Le sexe est requis',
            'sexe.in' => 'Le sexe doit être M (masculin) ou F (féminin)',
            
            'classe_sollicitee.required' => 'La classe sollicitée est requise',
            
            'demandeur_nom_complet.required' => 'Le nom complet du demandeur est requis',
            'demandeur_telephone.required' => 'Le téléphone du demandeur est requis',
            'demandeur_lien_legal.required' => 'Le lien légal du demandeur est requis',
            
            'pourcentage_provenance.numeric' => 'Le pourcentage doit être un nombre',
            'pourcentage_provenance.min' => 'Le pourcentage ne peut pas être inférieur à 0',
            'pourcentage_provenance.max' => 'Le pourcentage ne peut pas être supérieur à 100',
            
            'annee_scolaire_id.required' => 'L\'année scolaire est requise',
            'annee_scolaire_id.exists' => 'L\'année scolaire sélectionnée n\'existe pas',
            
            'etablissement_id.required' => 'L\'établissement est requis',
            'etablissement_id.exists' => 'L\'établissement sélectionné n\'existe pas',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nom_complet' => 'nom complet',
            'lieu_naissance' => 'lieu de naissance',
            'date_naissance' => 'date de naissance',
            'sexe' => 'sexe',
            'nationalite' => 'nationalité',
            'adresse' => 'adresse',
            'telephone_urgence' => 'téléphone d\'urgence',
            'classe_sollicitee' => 'classe sollicitée',
            'ecole_provenance' => 'école de provenance',
            'classe_provenance' => 'classe de provenance',
            'pourcentage_provenance' => 'pourcentage de provenance',
            'informations_sante' => 'informations santé',
            'informations_alimentation' => 'informations alimentation',
            'demandeur_nom_complet' => 'nom complet du demandeur',
            'demandeur_telephone' => 'téléphone du demandeur',
            'demandeur_email' => 'email du demandeur',
            'demandeur_lien_legal' => 'lien légal du demandeur',
            'demandeur_profession' => 'profession du demandeur',
            'statut_inscription' => 'statut d\'inscription',
            'matricule' => 'matricule',
            'raison_statut' => 'raison du statut',
            'date_changement_statut' => 'date de changement de statut',
            'annee_scolaire_id' => 'année scolaire',
            'etablissement_id' => 'établissement',
            'parent_id' => 'parent',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    public function prepareForValidation()
    {
        // Si c'est une mise à jour, les champs ne sont pas obligatoires
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            // On retire le required pour les mises à jour
            $this->replace(array_filter($this->all()));
        }
    }
}