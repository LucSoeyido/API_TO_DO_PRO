<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Tache extends Model
{
    //
    protected $fillable =[
        'libelle','user_id','priority','statut'
    ];
}
