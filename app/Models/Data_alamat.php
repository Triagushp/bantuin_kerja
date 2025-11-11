<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Data_alamat extends Model
{
    protected $table = 'data_alamat';
    protected $primaryKey ='id';
    protected $fillable = [ 'kode_transaksi','alamat','no_rumah','rt','rw','dusun','desa','kec','kab','provinsi'];
    public $timestamps = true;

}
