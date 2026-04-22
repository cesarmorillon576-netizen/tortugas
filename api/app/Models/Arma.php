<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tortuga;
class Arma extends Model
{
    protected $table = 'armas';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'tipo',
        'daño'
    ];

    public function tortugas(){
        return $this->hasMany(Tortuga::class);
    }
}
