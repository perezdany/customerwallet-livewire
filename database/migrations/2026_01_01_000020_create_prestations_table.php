<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestations', function (Blueprint $table) {
            $table->increments('id');
            $table->date('date_prestation')->nullable()->comment("Date de l'exécution de l'activitéDate de l'excution");
            $table->unsignedInteger('id_type_prestation')->nullable();
            $table->string('localisation', 100)->nullable()->comment('Localisation de la prestation exécutée');
            $table->unsignedInteger('id_contrat');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->unsignedInteger('created_by')->comment("on va mettre l'id du client qui a créé pour l'historique");

            $table->foreign('id_type_prestation')
                ->references('id')
                ->on('typeprestations')
                ->onDelete('set null')
                ->onUpdate('cascade');

            $table->foreign('id_contrat')
                ->references('id')
                ->on('contrats')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('created_by')
                ->references('id')
                ->on('utilisateurs')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('prestations');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};