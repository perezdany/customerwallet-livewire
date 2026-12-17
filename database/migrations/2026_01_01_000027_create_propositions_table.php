<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('propositions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('libele', 150);
            $table->string('path_doc', 150);
            $table->unsignedInteger('id_prospection')->nullable();
            $table->unsignedInteger('id_client')->nullable()->comment("Identifiant de l'entreprise");
            $table->tinyInteger('rejete')->comment("Si c'est rejeté(1) ou pas (0)");
            $table->text('motif')->nullable();
            $table->unsignedInteger('id_utilisateur');
            $table->dateTime('created_at')->useCurrent()->useCurrentOnUpdate();
            $table->dateTime('updated_at');

            $table->foreign('id_prospection')
                ->references('id')
                ->on('prospections')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('id_client')
                ->references('id')
                ->on('entreprises')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('id_utilisateur')
                ->references('id')
                ->on('utilisateurs')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('propositions');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};