<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doc extends Model
{
    use HasFactory;

    public $timestamps = true;

    protected $fillable = [
        'libele',
        'path_doc',
        'id_prospection',
        'id_contrat',
        'id_facture',
        'id_utilisateur',
        'id_entreprise',
    ];

    public function prospection(): BelongsTo
    {
        return $this->belongsTo(Prospection::class, 'id_prospection');
    }

    public function contrat(): BelongsTo
    {
        return $this->belongsTo(Contrat::class, 'id_contrat');
    }

    public function facture(): BelongsTo
    {
        return $this->belongsTo(Facture::class, 'id_facture');
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur');
    }

    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise');
    }
}
