<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
  public $timestamps = false;

    protected $fillable = [
        'apprenant_id', 'module_id', 'note', 'commentaire', 'type', 'badge'
    ];

    public function apprenant()
    {
        return $this->belongsTo(User::class, 'apprenant_id');
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}

