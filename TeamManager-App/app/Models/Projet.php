<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    /** @use HasFactory<\Database\Factories\ProjetFactory> */
    use HasFactory;
    protected $fillable = ['titre','description','date_debut','date_fin','chef_projet_id'];
    public $timestamps = false;

    public function chef_projet(){
        return $this->belongsTo(Employe::class,"chef_projet_id");
    }


    public function employes() {
        return $this->belongsToMany(Employe::class)->withPivot(['role','heures_prevues']);
    }
}
