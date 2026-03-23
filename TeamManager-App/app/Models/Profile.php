<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    /** @use HasFactory<\Database\Factories\ProfileFactory> */
    use HasFactory;
    protected $fillable = ['employe_id','telephone','adresse','date_naissance'];
    public $timestamps = false ;

    public function employe (){
        return $this->belongsTo(Employe::class);
    }
}
