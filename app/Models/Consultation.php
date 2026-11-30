<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    public $timestamps = false;   // la table n'a pas de colonne updated_at

    protected $fillable = ['user_id', 'memoire_id', 'date_lecture'];

    protected $casts = [
        'date_lecture' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function memoire()
    {
        return $this->belongsTo(Memoire::class);
    }
}
