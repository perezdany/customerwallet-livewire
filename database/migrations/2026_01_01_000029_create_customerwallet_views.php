<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $views = [
            'contrat_entr_services' => "
                CREATE VIEW `contrat_entr_services` AS
                SELECT
                    `contrats`.`id` AS `id`,
                    `contrats`.`titre_contrat` AS `titre_contrat`,
                    `contrats`.`montant` AS `montant`,
                    `contrats`.`debut_contrat` AS `debut_contrat`,
                    `contrats`.`jours` AS `jours`,
                    `contrats`.`mois` AS `mois`,
                    `contrats`.`annees` AS `annees`,
                    `contrats`.`fin_contrat` AS `fin_contrat`,
                    `contrats`.`id_entreprise` AS `id_entreprise`,
                    `contrats`.`created_at` AS `created_at`,
                    `contrats`.`updated_at` AS `updated_at`,
                    `contrats`.`path` AS `path`,
                    `contrats`.`proforma_file` AS `proforma_file`,
                    `contrats`.`bon_commande` AS `bon_commande`,
                    `contrats`.`reconduction` AS `reconduction`,
                    `contrats`.`avenant` AS `avenant`,
                    `contrats`.`etat` AS `etat`,
                    `contrats`.`id_contrat_parent` AS `id_contrat_parent`,
                    `contrats`.`id_type_prestation` AS `id_type_prestationt`,
                    `entreprises`.`nom_entreprise` AS `nom_entreprise`
                FROM `contrats`
                JOIN `entreprises` ON `contrats`.`id_entreprise` = `entreprises`.`id`
                JOIN `typeprestations` ON `contrats`.`id_type_prestation` = `typeprestations`.`id`
            ",
            'facture_entr_clts' => "
                CREATE VIEW `facture_entr_clts` AS
                SELECT
                    `factures`.`id` AS `id`,
                    `factures`.`numero_facture` AS `numero_facture`,
                    `factures`.`date_reglement` AS `date_reglement`,
                    `factures`.`date_emission` AS `date_emission`,
                    `factures`.`montant_facture` AS `montant_facture`,
                    `factures`.`id_contrat` AS `id_contrat`,
                    `factures`.`reglee` AS `reglee`,
                    `factures`.`annulee` AS `annulee`,
                    `factures`.`created_at` AS `created_at`,
                    `factures`.`updated_at` AS `updated_at`,
                    `factures`.`created_by` AS `created_by`,
                    `factures`.`file_path` AS `file_path`,
                    `contrats`.`titre_contrat` AS `titre_contrat`,
                    `contrats`.`montant` AS `montant`,
                    `contrats`.`debut_contrat` AS `debut_contrat`,
                    `contrats`.`fin_contrat` AS `fin_contrat`,
                    `contrats`.`id_entreprise` AS `id_entreprise`,
                    `entreprises`.`nom_entreprise` AS `nom_entreprise`
                FROM `factures`
                JOIN `contrats` ON `factures`.`id_contrat` = `contrats`.`id`
                JOIN `entreprises` ON `contrats`.`id_entreprise` = `entreprises`.`id`
            ",
            'interlocuteur_entrs' => "
                CREATE VIEW `interlocuteur_entrs` AS
                SELECT
                    `interlocuteurs`.`id` AS `id`,
                    `interlocuteurs`.`titre` AS `titre`,
                    `interlocuteurs`.`nom` AS `nom`,
                    `interlocuteurs`.`tel` AS `tel`,
                    `interlocuteurs`.`email` AS `email`,
                    `interlocuteurs`.`fonction` AS `fonction`,
                    `interlocuteurs`.`id_entreprise` AS `id_entreprise`,
                    `interlocuteurs`.`created_at` AS `created_at`,
                    `interlocuteurs`.`updated_at` AS `updated_at`,
                    `interlocuteurs`.`created_by` AS `created_by`,
                    `professions`.`intitule` AS `intitule`,
                    `entreprises`.`nom_entreprise` AS `nom_entreprise`,
                    `utilisateurs`.`nom_prenoms` AS `nom_prenoms`
                FROM `interlocuteurs`
                JOIN `entreprises` ON `interlocuteurs`.`id_entreprise` = `entreprises`.`id`
                JOIN `professions` ON `interlocuteurs`.`fonction` = `professions`.`id`
                JOIN `utilisateurs` ON `interlocuteurs`.`created_by` = `utilisateurs`.`id`
            ",
            'prest_service_contrats' => "
                CREATE VIEW `prest_service_contrats` AS
                SELECT
                    `prestation_services`.`service_id` AS `service_id`,
                    `prestation_services`.`contrat_id` AS `contrat_id`,
                    `contrats`.`id` AS `id`,
                    `contrats`.`titre_contrat` AS `titre_contrat`,
                    `contrats`.`montant` AS `montant`,
                    `contrats`.`debut_contrat` AS `debut_contrat`,
                    `contrats`.`fin_contrat` AS `fin_contrat`,
                    `contrats`.`id_entreprise` AS `id_entreprise`,
                    `contrats`.`created_at` AS `created_at`,
                    `contrats`.`updated_at` AS `updated_at`,
                    `contrats`.`path` AS `path`,
                    `contrats`.`proforma_file` AS `proforma_file`,
                    `contrats`.`bon_commande` AS `bon_commande`,
                    `contrats`.`reconduction` AS `reconduction`,
                    `contrats`.`avenant` AS `avenant`,
                    `contrats`.`etat` AS `etat`,
                    `contrats`.`id_contrat_parent` AS `id_contrat_parent`,
                    `contrats`.`id_type_prestation` AS `id_type_prestationt`,
                    `entreprises`.`nom_entreprise` AS `nom_entreprise`
                FROM `contrats`
                JOIN `entreprises` ON `contrats`.`id_entreprise` = `entreprises`.`id`
                JOIN `prestation_services` ON `prestation_services`.`contrat_id` = `contrats`.`id`
                JOIN `typeprestations` ON `contrats`.`id_type_prestation` = `typeprestations`.`id`
            ",
        ];

        foreach ($views as $viewName => $createSql) {
            DB::statement("DROP VIEW IF EXISTS `{$viewName}`");
            DB::statement($createSql);
        }
    }

    public function down(): void
    {
        $views = [
            'prest_service_contrats',
            'interlocuteur_entrs',
            'facture_entr_clts',
            'contrat_entr_services',
        ];

        foreach ($views as $viewName) {
            DB::statement("DROP VIEW IF EXISTS `{$viewName}`");
        }
    }
};