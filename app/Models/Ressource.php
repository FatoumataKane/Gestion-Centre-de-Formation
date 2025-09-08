<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ressource extends Model
{
            public $timestamps = false;

    protected $fillable = [
        'titre', 'description', 'type', 'fichier', 'lien', 'module_id', 'ajoute_par'
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function auteur()
    {
        return $this->belongsTo(User::class, 'ajoute_par');
    }
}

