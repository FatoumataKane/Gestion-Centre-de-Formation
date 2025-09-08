<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cohorte extends Model
{
    public $timestamps = false;

      protected $fillable = ['name', 'period', 'description', 'responsable_id'];

    public function responsable()
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function classes()
    {
        return $this->hasMany(Classe::class);
    }
}
