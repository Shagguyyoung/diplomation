<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;

    protected $table = 'profils_auditeurs';

    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'identifiant',
        'telephone',
        'date_naissance',
        'lieu_naissance',
        'pays_naissance',
        'genre',
        'ville_residence',
        'pays_residence',
        'poste_occupe',
        'employeur',
        'promotion',(data / finance / logistique),
        'filiere',
        'status',
        'photo_path',
    ];

    public function user()
{
    return $this->belongsTo(\App\Models\Etudiant::class);
}

}
