<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agence extends Model
{
    protected $fillable = [
        'nom',
        'url_site',
        'email',
        'statut',
        'notes',
        'derniere_relance_le'
    ];
}
