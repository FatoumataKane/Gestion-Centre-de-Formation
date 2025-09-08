<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
        public $timestamps = false;

   protected $fillable = ['title', 'description', 'duration', 'formateur_id'];

    public function formateur()
    {
        return $this->belongsTo(User::class, 'formateur_id');
    }

    public function briefs()
    {
        return $this->hasMany(Brief::class);
    }
}
