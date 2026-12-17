<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('docs', function (Blueprint $table) {
            $table->increments('id')->comment('Idientifiant du fichier');
            $table->string('libele', 100)->comment('Nom du fichier');
            $table->string('path_doc', 150)->comment("Chemin d'accès");
            $table->unsignedInteger('id_prospection')->nullable();
            $table->unsignedInteger('id_contrat')->nullable();
            $table->unsignedInteger('id_facture')->nullable();
            $table->unsignedInteger('id_utilisateur')->nullable();
            $table->unsignedInteger('id_entreprise')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_prospection')
                ->references('id')
                ->on('prospections')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('id_contrat')
                ->references('id')
                ->on('contrats')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('id_facture')
                ->references('id')
                ->on('factures')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('id_utilisateur')
                ->references('id')
                ->on('utilisateurs')
                ->onDelete('set null')
                ->onUpdate('cascade');

            $table->foreign('id_entreprise')
                ->references('id')
                ->on('entreprises')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('docs');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};