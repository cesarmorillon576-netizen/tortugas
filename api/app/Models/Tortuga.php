<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Arma;
class Tortuga extends Model
{
    protected $table = 'tortugas';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'color_antifaz',
        'edad',
        'arma_id',
    ];  

    public function arma(){
        return $this->belongsTo(Arma::class);
    }
}
