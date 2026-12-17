<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compterendu extends Model
{
    use HasFactory;

    public $timestamps =  true;

    protected $fillable = [
        'libele', 'path_doc', 'id_prospection', 'id_entreprise', 'id_utilisateur'
    ];

    public function prospection(): BelongsTo
    {
        return $this->belongsTo(Prospection::class, 'id_prospection');
    }

    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise');
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur');
    }
}
