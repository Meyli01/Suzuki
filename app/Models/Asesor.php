<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asesor extends Model
{
    //
    use HasFactory;
    // protected $primarykey = 'id_asesor';
    protected $table = "asesores";
    protected $fillable = [
        'name',
        'apepat',
        'apemat',
        'edad',
        'email',
        'id_venta',
        'role_id'
    ] ;
    public function tipoVenta()
    {
        return $this->belongsTo(TipoVenta::class,'id_venta','id_venta');
     }
     public function role (){
        return $this->belongsTo(Role::class);
     }
}
