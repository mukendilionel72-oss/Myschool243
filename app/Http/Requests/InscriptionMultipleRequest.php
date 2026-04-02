<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;

class InscriptionMultipleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            // INFORMATION DU PARENT
            'parent_nom_complet' => 'required|string|max:200',
            'parent_sexe' => 'required|in:M,F',
            'parent_telephone' => 'required|string|max:20',
            'parent_email' => 'nullable|email|max:100',
            'parent_profession' => 'nullable|string|max:100',
            'parent_adresse' => 'nullable|string|max:255',
            'parent_type' => 'required|in:pere,mere,tuteur',
            
            // CONTEXTE DE L'INSCRIPTION
            'etablissement_id' => 'required|exists:etablissements,id',
            'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
            
            // ENFANTS À INSCRIRE
            'enfants' => 'required|array|min:1|max:10',
            
            // VALIDATION AUTOMATIQUE
            'auto_validate' => 'nullable|boolean',
        ];

        // CHAMPS OBLIGATOIRES POUR CHAQUE ENFANT
        $rules['enfants.*.nom_complet_eleve'] = 'required|string|max:200';
        $rules['enfants.*.date_naissance_eleve'] = 'required|date';
        $rules['enfants.*.sexe_eleve'] = 'required|in:M,F';
        $rules['enfants.*.classe_sollicitee_id'] = 'required|exists:classes,id';
        
        // CHAMPS OPTIONNELS (tous nullable)
        $rules['enfants.*.lieu_naissance_eleve'] = 'nullable|string|max:100';
        $rules['enfants.*.nationalite_eleve'] = 'nullable|string|max:50';
        $rules['enfants.*.adresse_eleve'] = 'nullable|string|max:255';
        $rules['enfants.*.telephone_urgence'] = 'nullable|string|max:20';
        $rules['enfants.*.ecole_provenance'] = 'nullable|string|max:200';
        $rules['enfants.*.classe_provenance'] = 'nullable|string|max:50';
        $rules['enfants.*.pourcentage_provenance'] = 'nullable|numeric|min:0|max:100';
        $rules['enfants.*.informations_sante'] = 'nullable|string';
        $rules['enfants.*.informations_alimentation'] = 'nullable|string';
        $rules['enfants.*.langue_parlee'] = 'nullable|string|max:100';
        $rules['enfants.*.religion'] = 'nullable|string|max:50';
        $rules['enfants.*.transport'] = 'nullable|string|max:100';
        $rules['enfants.*.contact_provenance'] = 'nullable|string|max:20';
        $rules['enfants.*.informations_specifiques'] = 'nullable|string';
        
        // PHOTO (optionnelle)
        $rules['enfants.*.photo_eleve'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';

        return $rules;
    }

    public function messages(): array
    {
        return [
            // MESSAGES POUR LE PARENT
            'parent_nom_complet.required' => 'Le nom complet du parent est requis',
            'parent_sexe.required' => 'Le sexe du parent est requis',
            'parent_telephone.required' => 'Le téléphone du parent est requis',
            'parent_type.required' => 'Le type de parent est requis',
            
            // MESSAGES POUR LE CONTEXTE
            'etablissement_id.required' => 'L\'établissement est requis',
            'annee_scolaire_id.required' => 'L\'année scolaire est requise',
            
            // MESSAGES POUR LES ENFANTS
            'enfants.required' => 'Veuillez ajouter au moins un enfant',
            'enfants.min' => 'Veuillez ajouter au moins un enfant',
            'enfants.max' => 'Vous ne pouvez pas inscrire plus de 10 enfants en une seule fois',
            
            // MESSAGES POUR LES DONNÉES DES ENFANTS
            'enfants.*.nom_complet_eleve.required' => 'Le nom complet de l\'enfant est requis',
            'enfants.*.date_naissance_eleve.required' => 'La date de naissance de l\'enfant est requise',
            'enfants.*.sexe_eleve.required' => 'Le sexe de l\'enfant est requis',
            'enfants.*.classe_sollicitee_id.required' => 'La classe sollicitée est requise',
            
            // MESSAGES POUR L'IMAGE
            'enfants.*.photo_eleve.image' => 'Le fichier doit être une image valide',
            'enfants.*.photo_eleve.mimes' => 'L\'image doit être au format jpeg, png, jpg ou gif',
            'enfants.*.photo_eleve.max' => 'L\'image ne doit pas dépasser 2 Mo',
        ];
    }

    public function attributes(): array
    {
        $attributes = [
            // ATTRIBUTS DU PARENT
            'parent_nom_complet' => 'nom complet du parent',
            'parent_sexe' => 'sexe du parent',
            'parent_telephone' => 'téléphone du parent',
            'parent_email' => 'email du parent',
            'parent_profession' => 'profession du parent',
            'parent_adresse' => 'adresse du parent',
            'parent_type' => 'type de parent',
            
            // ATTRIBUTS DU CONTEXTE
            'etablissement_id' => 'établissement',
            'annee_scolaire_id' => 'année scolaire',
            
            // ATTRIBUTS DES ENFANTS
            'enfants' => 'liste des enfants',
        ];

        if ($this->has('enfants')) {
            foreach (array_keys($this->input('enfants')) as $index) {
                $childAttributes = [
                    "enfants.{$index}.nom_complet_eleve" => 'nom complet de l\'enfant',
                    "enfants.{$index}.date_naissance_eleve" => 'date de naissance',
                    "enfants.{$index}.lieu_naissance_eleve" => 'lieu de naissance',
                    "enfants.{$index}.sexe_eleve" => 'sexe',
                    "enfants.{$index}.nationalite_eleve" => 'nationalité',
                    "enfants.{$index}.adresse_eleve" => 'adresse',
                    "enfants.{$index}.telephone_urgence" => 'téléphone d\'urgence',
                    "enfants.{$index}.classe_sollicitee_id" => 'classe sollicitée',
                    "enfants.{$index}.ecole_provenance" => 'école de provenance',
                    "enfants.{$index}.classe_provenance" => 'classe de provenance',
                    "enfants.{$index}.pourcentage_provenance" => 'pourcentage de provenance',
                    "enfants.{$index}.informations_sante" => 'informations santé',
                    "enfants.{$index}.informations_alimentation" => 'informations alimentation',
                    "enfants.{$index}.photo_eleve" => 'photo de l\'enfant',
                    "enfants.{$index}.langue_parlee" => 'langue parlée',
                    "enfants.{$index}.religion" => 'religion',
                    "enfants.{$index}.transport" => 'transport',
                    "enfants.{$index}.contact_provenance" => 'contact de provenance',
                    "enfants.{$index}.informations_specifiques" => 'informations spécifiques',
                ];
                
                $attributes = array_merge($attributes, $childAttributes);
            }
        }

        return $attributes;
    }

    protected function prepareForValidation()
    {
        if ($this->has('enfants')) {
            $enfants = $this->enfants;
            
            foreach ($enfants as $index => $enfant) {
                $enfants[$index]['nom_complet_eleve'] = trim($enfant['nom_complet_eleve'] ?? '');
                $enfants[$index]['lieu_naissance_eleve'] = trim($enfant['lieu_naissance_eleve'] ?? '');
                $enfants[$index]['nationalite_eleve'] = trim($enfant['nationalite_eleve'] ?? '');
                $enfants[$index]['adresse_eleve'] = trim($enfant['adresse_eleve'] ?? '');
                $enfants[$index]['ecole_provenance'] = trim($enfant['ecole_provenance'] ?? '');
                $enfants[$index]['classe_provenance'] = trim($enfant['classe_provenance'] ?? '');
                $enfants[$index]['informations_sante'] = trim($enfant['informations_sante'] ?? '');
                $enfants[$index]['informations_alimentation'] = trim($enfant['informations_alimentation'] ?? '');
                $enfants[$index]['langue_parlee'] = trim($enfant['langue_parlee'] ?? '');
                $enfants[$index]['religion'] = trim($enfant['religion'] ?? '');
                $enfants[$index]['transport'] = trim($enfant['transport'] ?? '');
                $enfants[$index]['contact_provenance'] = trim($enfant['contact_provenance'] ?? '');
                $enfants[$index]['informations_specifiques'] = trim($enfant['informations_specifiques'] ?? '');
                
                if (isset($enfant['pourcentage_provenance']) && is_numeric($enfant['pourcentage_provenance'])) {
                    $enfants[$index]['pourcentage_provenance'] = floatval($enfant['pourcentage_provenance']);
                }
            }
            
            $this->merge(['enfants' => $enfants]);
        }
        
        $this->merge([
            'parent_nom_complet' => trim($this->parent_nom_complet ?? ''),
            'parent_email' => trim(strtolower($this->parent_email ?? '')),
            'parent_profession' => trim($this->parent_profession ?? ''),
            'parent_adresse' => trim($this->parent_adresse ?? ''),
        ]);
        
        if ($this->has('auto_validate')) {
            $this->merge([
                'auto_validate' => filter_var($this->auto_validate, FILTER_VALIDATE_BOOLEAN)
            ]);
        }
    }
}