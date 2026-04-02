# Introduction

API mobile pour l'application Windev - Gestion scolaire adaptée au contexte de la RDC

<aside>
    <strong>Base URL</strong>: <code>http://localhost</code>
</aside>

Bienvenue sur l'API mobile de **SchoolApp RDC**.

## 📱 Fonctionnalités
- **Authentification** des élèves
- **Consultation des notes** et bulletins
- **Emploi du temps** en temps réel
- **Historique des paiements** et factures
- **Suivi des absences** justifiées et non justifiées
- **Profil complet** de l'élève

## 🔐 Authentification
L'API utilise l'authentification par **token Bearer**. Pour obtenir un token :
1. Appelez l'endpoint `/api/mobile/login` avec les identifiants de l'élève
2. Récupérez le token dans la réponse
3. Incluez-le dans le header `Authorization: Bearer {token}` pour les requêtes suivantes

<aside class="notice">
Tous les endpoints protégés nécessitent un token valide. Les tokens expirent après 24h d'inactivité.
</aside>

## 📋 Formats de réponse
Toutes les réponses sont au format JSON avec la structure suivante :
```json
{
    "success": true|false,
    "message": "Message optionnel",
    "data": {} // ou []
}
```

## 🚀 Pour les développeurs Windev
Cette API est optimisée pour une intégration facile avec **Windev Mobile**. 
Les structures de données sont plates et les noms de champs sont en français pour faciliter le mapping.

