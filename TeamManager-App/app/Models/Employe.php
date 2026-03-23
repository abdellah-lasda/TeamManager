<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeFactory> */
    use HasFactory;
    protected $fillable = ['nom','prenom','email','date_embauche','service_id'];
    public $timestamps = false ;

    public function service (){
        return $this->belongsTo(Service::class);
    }
    
    public function profile (){
        return $this->hasOne(Profile::class);
    }

    public function projets_chef(){
        return $this->hasMany(Projet::class,'chef_projet_id');
    }

    public function projets(){
        return $this->belongsToMany(Projet::class)->withPivot(['role','heures_prevues']);
    }
}
