# CUSTOMERWALLET

Application Laravel de gestion de portefeuille client permettant de centraliser les entreprises clientes, les prospects et les cibles à démarcher, les contrats, les prestations, la facturation, les paiements, le suivi documentaire et les tableaux de bord analytiques.

---

## Fonctionnalités principales

* **Gestion du portefeuille & prospection** : centralisation des entreprises clientes, des prospects et des cibles à démarcher pour les convertir en clients, avec suivi des interlocuteurs, prospections, comptes rendus et actions de suivi.
* **Droits d'accès par département et rôle** : chaque département gère les données de son périmètre (par exemple, les comptables gèrent l'ajout et la modification des factures ; les commerciaux enregistrent les clients, prospects et cibles ; les managers et administrateurs disposent de l'ensemble des droits).
* **Tableaux de bord & graphiques** : visualisation du chiffre d'affaires (dans l'esprit de Gescom), du suivi des nouveaux clients de l'année et de la répartition des services vendus.
* **Gestion documentaire via Laravel** : stockage et consultation des fichiers liés aux contrats, factures, propositions, comptes rendus et autres documents directement via le système de fichiers de Laravel.

---

## Architecture de la base de données

Le schéma relationnel repose sur **25 migrations de tables** (incluant clés étrangères et index) et **1 migration regroupant les vues SQL** (`2026_01_01_000029_create_customerwallet_views.php`), soit **29 fichiers de migration** :

* **Référentiels, départements & sécurité** : `departements`, `roles`, `utilisateurs`, `user_roles`, `permissions`, `permission_utilisateur`, `personal_access_tokens`, `pays`, `statutentreprises`, `professions`, `categories`, `typeprestations`, `services`
* **Clients, prospects, cibles & prospection** : `entreprises`, `cibles`, `interlocuteurs`, `prospections`, `prospection_services`, `suivis`
* **Contrats, prestations & finances** : `contrats`, `prestations`, `prestation_services`, `factures`, `paiements`
* **Documents & propositions** : `compterendus`, `docfactures`, `docs`, `propositions`
* **Vues SQL** : `contrat_entr_services`, `facture_entr_clts`, `interlocuteur_entrs`, `prest_service_contrats`

---

## Installation

### 1. Cloner le projet et installer les dépendances

```bash
git clone https://github.com/perezdany/customer-wallet2.1 customerwallet
cd customerwallet
composer install