<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
        public $timestamps = false;

    protected $fillable = ['name', 'cohorte_id', 'formateur_id'];

    public function cohorte()
    {
        return $this->belongsTo(Cohorte::class);
    }

    public function formateur()
    {
        return $this->belongsTo(User::class, 'formateur_id');
    }

    public function apprenants()
    {
        return $this->belongsToMany(User::class, 'class_user');
    }
}
