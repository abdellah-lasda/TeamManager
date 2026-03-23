<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class employe_projet extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeProjetFactory> */
    use HasFactory;
    protected $fillable = ['employe_id','projet_id','role','heures_prevues'];
}
