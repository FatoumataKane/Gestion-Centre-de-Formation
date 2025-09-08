<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Travaux extends Model
{
    protected $table = 'travaux'; // pas obligatoire car Laravel devine bien ici
 public $timestamps = false;
    protected $fillable = [
        'brief_id',
        'apprenant_id',
        'fichier',
        'lien',
        'statut',
        'commentaire',
        'note'
    ];

    public function brief()
    {
        return $this->belongsTo(Brief::class);
    }

    public function apprenant()
    {
        return $this->belongsTo(User::class, 'apprenant_id');
    }
}
