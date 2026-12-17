<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cibles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nom', 60);
            $table->string('adresse', 100)->nullable()->comment('adresse gégraphique');
            $table->string('contact', 30)->nullable();
            $table->unsignedInteger('id_pays');
            $table->dateTime('created_at');
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->integer('created_by');

            $table->foreign('id_pays')
                ->references('id')
                ->on('pays')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('cibles');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};