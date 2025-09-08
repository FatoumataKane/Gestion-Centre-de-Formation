<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brief extends Model
{
            public $timestamps = false;

     protected $fillable = ['title', 'description', 'deadline', 'module_id'];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
