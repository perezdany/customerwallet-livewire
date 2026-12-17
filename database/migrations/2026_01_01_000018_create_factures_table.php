<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->increments('id');
            $table->string('numero_facture', 30)->comment('Numéro de la facture définit a la compta');
            $table->date('date_reglement')->nullable()->comment('Date limite de règlement');
            $table->date('date_emission')->comment('date_emission');
            $table->integer('montant_facture')->comment('montant de la facture');
            $table->unsignedInteger('id_contrat');
            $table->integer('reglee')->comment('Qui définit si la facture est reglée(1) ou pas(0) ou annulée(2)');
            $table->boolean('annulee')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->unsignedInteger('created_by');
            $table->string('file_path', 150)->nullable();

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
        Schema::dropIfExists('factures');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};