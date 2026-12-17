<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compterendus', function (Blueprint $table) {
            $table->increments('id');
            $table->string('libele', 150);
            $table->string('path_doc', 150);
            $table->unsignedInteger('id_prospection')->nullable();
            $table->unsignedInteger('id_entreprise')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->unsignedInteger('id_utilisateur');

            $table->foreign('id_prospection')
                ->references('id')
                ->on('prospections')
                ->onDelete('cascade')
                ->onUpdate('cascade');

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
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('compterendus');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};