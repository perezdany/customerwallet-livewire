<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prospections', function (Blueprint $table) {
            $table->increments('id');
            $table->date('date_prospection')->comment('date a laquelle la prospection sera effectuée');
            $table->integer('duree_jours')->nullable();
            $table->date('date_fin')->nullable()->comment('date de fin de propspection');
            $table->unsignedInteger('id_entreprise');
            $table->unsignedInteger('id_utilisateur')->comment("l'id du client qui a créé pour l'historique");
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->unsignedInteger('interlocuteur');
            $table->string('path_cr', 150)->nullable()->comment('fichier du compte rendu');
            $table->string('facture_path', 150)->nullable();

            $table->foreign('id_entreprise')
                ->references('id')
                ->on('entreprises')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('id_utilisateur')
                ->references('id')
                ->on('utilisateurs')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('interlocuteur')
                ->references('id')
                ->on('interlocuteurs')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('prospections');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};