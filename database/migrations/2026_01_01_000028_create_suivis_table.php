<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suivis', function (Blueprint $table) {
            $table->increments('id');
            $table->date('date_activite');
            $table->time('heure_action');
            $table->text('action');
            $table->string('name_interl', 100);
            $table->string('tel_interl', 30);
            $table->text('comment');
            $table->unsignedInteger('id_utilisateur')->comment('Celui qui rempli les infos');
            $table->unsignedInteger('id_entreprise');
            $table->dateTime('created_at');
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_utilisateur')
                ->references('id')
                ->on('utilisateurs')
                ->onDelete('cascade')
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
        Schema::dropIfExists('suivis');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};