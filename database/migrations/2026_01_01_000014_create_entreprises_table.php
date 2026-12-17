<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entreprises', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nom_entreprise', 100);
            $table->date('client_depuis')->nullable();
            $table->string('adresse', 100)->nullable()->comment('Abidjan BP 250 etc');
            $table->unsignedInteger('id_statutentreprise')->nullable();
            $table->boolean('particulier')->nullable()->comment('Si il est particulier(1) sinon (0)');
            $table->string('chiffre_affaire', 30)->nullable();
            $table->string('nb_employes', 10)->nullable();
            $table->year('date_creation')->nullable();
            $table->string('telephone', 60)->nullable()->comment('2700245613');
            $table->string('mobile', 30)->nullable()->comment('Téléphone mobile');
            $table->boolean('etat')->nullable()->comment('Si le client est actif ou pas ');
            $table->unsignedInteger('id_pays')->nullable();
            $table->string('activite', 100)->nullable();
            $table->string('adresse_email', 30)->nullable();
            $table->string('site_web', 60)->nullable();
            $table->string('dirigeant', 150)->nullable()->comment('Le nom du dirigeant');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->integer('created_by')->comment("on va mettre l'id du client qui a créé pour l'historique");

            $table->foreign('id_statutentreprise')
                ->references('id')
                ->on('statutentreprises')
                ->onDelete('set null')
                ->onUpdate('cascade');

            $table->foreign('id_pays')
                ->references('id')
                ->on('pays')
                ->onDelete('set null')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('entreprises');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};