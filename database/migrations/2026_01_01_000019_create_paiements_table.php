<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('paiement')->comment('montant du paiement');
            $table->unsignedInteger('id_facture');
            $table->date('date_paiement')->comment('date du paiement');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->integer('created_by')->comment("on va mettre l'id du client qui a créé pour l'historique");

            $table->foreign('id_facture')
                ->references('id')
                ->on('factures')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('paiements');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};