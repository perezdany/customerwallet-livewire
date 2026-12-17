<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entreprise extends Model
{
    use HasFactory;

    public $timestamps = true;
    
    protected $fillable = [
       'nom_entreprise', 'client_depuis', 'adresse', 'id_statutentreprise', 'particulier',
       'date_creation', 'chiffre_affaire', 'nb_employes', 'telephone', 'mobile', 'etat', 'id_pays',
        'activite', 'adresse_email', 'site_web', 'dirigeant', 'created_by',
    ];


    public function contrats(): HasMany
    {
        return $this->hasMany(Contrat::class, 'id_entreprise');
    }

    public function statutEntreprise(): BelongsTo
    {
        return $this->belongsTo(Statutentreprise::class, 'id_statutentreprise');
    }

    public function pays(): BelongsTo
    {
        return $this->belongsTo(Pays::class, 'id_pays');
    }

    public function interlocuteurs(): HasMany
    {
        return $this->hasMany(Interlocuteur::class, 'id_entreprise');
    }

    public function prospections(): HasMany
    {
        return $this->hasMany(Prospection::class, 'id_entreprise');
    }

    public function suivis(): HasMany
    {
        return $this->hasMany(Suivi::class, 'id_entreprise');
    }

}
