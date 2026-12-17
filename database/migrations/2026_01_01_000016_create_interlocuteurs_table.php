<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interlocuteurs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('titre', 4);
            $table->string('nom', 100);
            $table->string('tel', 30)->comment('(+225)01022560/(+225)1542568742');
            $table->string('email', 30)->nullable();
            $table->unsignedInteger('fonction')->nullable()->comment("la fonction de l'interlocuteur");
            $table->unsignedInteger('id_entreprise')->comment('il appartient à une entreprise cliente');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->integer('created_by')->nullable()->comment("on va mettre l'id du client qui a créé pour l'historique");

            $table->foreign('id_entreprise')
                ->references('id')
                ->on('entreprises')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('fonction')
                ->references('id')
                ->on('professions')
                ->onDelete('set null')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('interlocuteurs');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};