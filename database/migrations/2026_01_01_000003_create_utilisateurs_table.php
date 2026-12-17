<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('login', 50);
            $table->string('password', 170);
            $table->string('nom_prenoms', 100);
            $table->unsignedInteger('departements_id');
            $table->string('poste', 60);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->useCurrent();
            $table->integer('created_by');
            $table->boolean('active');
            $table->unsignedInteger('roles_id')->nullable();
            $table->integer('login_token')->nullable();
            $table->integer('count_login')->nullable();

            $table->foreign('departements_id')
                ->references('id')
                ->on('departements')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->foreign('roles_id')
                ->references('id')
                ->on('roles')
                ->onDelete('set null')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('utilisateurs');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};