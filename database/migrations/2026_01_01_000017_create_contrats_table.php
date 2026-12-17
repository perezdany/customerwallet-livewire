<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contrats', function (Blueprint $table) {
            $table->increments('id');
            $table->string('titre_contrat', 60)->comment("ex: contrat d'audit BICICI");
            $table->integer('montant');
            $table->integer('reste_a_payer')->nullable();
            $table->date('date_solde')->nullable()->comment('Date a laquelle le montant doit être réglé de façon définitive');
            $table->date('debut_contrat');
            $table->integer('jours')->nullable();
            $table->integer('mois')->nullable();
            $table->integer('annees')->nullable();
            $table->date('fin_contrat')->nullable();
            $table->unsignedInteger('id_entreprise');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->integer('created_by')->comment("on va mettre l'id du client qui a créé pour l'historique");
            $table->boolean('statut_solde');
            $table->string('path', 100)->nullable();
            $table->string('proforma_file', 150)->nullable();
            $table->string('bon_commande', 150)->nullable();
            $table->integer('reconduction')->comment('un contrat peu etre renouvelé automatiquement(1) accord parite(2) ou pas reconduit(0)');
            $table->boolean('avenant')->comment('Si le contrat est un avenant ou pas');
            $table->tinyInteger('etat');
            $table->integer('id_contrat_parent')->nullable()->comment("L'id du contrat parent si c'est un avenant");
            $table->unsignedInteger('id_type_prestation');

            $table->foreign('id_entreprise')
                ->references('id')
                ->on('entreprises')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('id_type_prestation')
                ->references('id')
                ->on('typeprestations')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('contrats');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};